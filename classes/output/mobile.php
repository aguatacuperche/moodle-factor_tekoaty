<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace factor_tekoaty\output;

use factor_tekoaty\local\request;

/**
 * The factor in the Moodle app.
 *
 * @package    factor_tekoaty
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mobile {
    /**
     * The link of the notice opens the page of the request instead of the site in a window. No entry in the menu.
     *
     * @param array $args What the app sends.
     * @return array
     */
    public static function mobile_init(array $args): array {
        return [
            'templates' => [],
            'javascript' => self::bare_js((string) file_get_contents(__DIR__ . '/../../app/links.js')),
            'otherdata' => '',
            'disabled' => true,
        ];
    }

    /** @var string The page's script: the key of this phone, kept by the app per account, and the signed answers. */
    private const KEYS_JS = <<<'JS'
var self = this;
var site = this.CoreSitesProvider.getCurrentSite();
var storekey = 'factor_tekoaty_' + site.getId();
var stored = function () {
    try {
        return JSON.parse(window.localStorage.getItem(storekey) || 'null');
    } catch (e) {
        return null;
    }
};
var tobase64 = function (bytes) {
    var text = '';
    for (var i = 0; i < bytes.length; i++) {
        text += String.fromCharCode(bytes[i]);
    }
    return window.btoa(text);
};
var frombase64 = function (text) {
    var raw = window.atob(text);
    var bytes = new Uint8Array(raw.length);
    for (var i = 0; i < raw.length; i++) {
        bytes[i] = raw.charCodeAt(i);
    }
    return bytes;
};
this.tekoatyEnrolled = !!stored();
this.tekoatyBusy = false;
this.tekoatyFailed = false;
this.tekoatyAnswer = function (requestid, choice) {
    var keys = stored();
    var subtle = window.crypto && window.crypto.subtle;
    if (!keys || !subtle) {
        self.tekoatyEnrolled = false;
        return;
    }
    self.tekoatyBusy = true;
    self.tekoatyFailed = false;
    return subtle.importKey('raw', frombase64(keys.secret), {name: 'HMAC', hash: 'SHA-256'}, false, ['sign'])
        .then(function (key) {
            return subtle.sign('HMAC', key, new TextEncoder().encode(requestid + ':' + choice));
        })
        .then(function (signature) {
            return site.write('factor_tekoaty_answer', {
                requestid: requestid,
                choice: String(choice),
                device: keys.device,
                proof: tobase64(new Uint8Array(signature)),
            }, {getFromCache: false, saveToCache: false});
        })
        .then(function (result) {
            if (result && result.status === 'notenrolled') {
                window.localStorage.removeItem(storekey);
                self.tekoatyEnrolled = false;
                return;
            }
            return self.refreshContent(false);
        })
        .catch(function () {
            self.tekoatyFailed = true;
        })
        .finally(function () {
            self.tekoatyBusy = false;
        });
};
this.tekoatyEnrol = function () {
    var code = self.CONTENT_OTHERDATA.code;
    var keys = stored();
    if (keys && keys.code === code) {
        self.tekoatyState = 'done';
        return;
    }
    self.tekoatyState = 'working';
    var label = window.device && window.device.model ? String(window.device.model) : '';
    return site.write('factor_tekoaty_enrol', {code: code, label: label}, {getFromCache: false, saveToCache: false})
        .then(function (result) {
            if (result && result.registered) {
                window.localStorage.setItem(storekey, JSON.stringify({device: result.device, secret: result.secret, code: code}));
                self.tekoatyEnrolled = true;
                self.tekoatyState = 'done';
            } else {
                self.tekoatyState = 'failed';
            }
        })
        .catch(function () {
            self.tekoatyState = 'failed';
        });
};
if (this.CONTENT_OTHERDATA && this.CONTENT_OTHERDATA.code) {
    this.tekoatyEnrol();
}
JS;

    /**
     * The request: who is signing in, from where, the three numbers and «It was not me»; or what happened to it. The
     * answer goes signed with this phone's key; a phone without it is told how to register.
     *
     * @param array $args The request (r), from the notice's link; without it, the one waiting.
     * @return array
     */
    public static function mobile_approve_view(array $args): array {
        global $OUTPUT, $USER;
        $id = (int) ($args['r'] ?? 0);
        $request = $id ? request::get($id, (int) $USER->id) : request::latest((int) $USER->id);
        return [
            'templates' => [[
                'id' => 'main',
                'html' => $OUTPUT->render_from_template(
                    'factor_tekoaty/mobile_approve',
                    approval::context($request, $USER, false)
                ),
            ]],
            'javascript' => self::KEYS_JS,
            'otherdata' => ['code' => ''],
        ];
    }

    /**
     * Register this phone with the code of the setup page: the app gets its key and keeps it.
     *
     * @param array $args The code (c), from the link or the QR.
     * @return array
     */
    public static function mobile_enrol_view(array $args): array {
        global $OUTPUT;
        return [
            'templates' => [[
                'id' => 'main',
                'html' => $OUTPUT->render_from_template('factor_tekoaty/mobile_enrol', []),
            ]],
            'javascript' => self::KEYS_JS,
            'otherdata' => ['code' => clean_param((string) ($args['c'] ?? ''), PARAM_ALPHANUM)],
        ];
    }

    /**
     * A script as the phone gets it: without the comments that start a line (the licence header and the notes).
     *
     * @param string $js The script as it is in the plugin.
     * @return string
     */
    private static function bare_js(string $js): string {
        $js = (string) preg_replace('~^[ \t]*/\*.*?\*/[ \t]*\R?~ms', '', $js);
        return (string) preg_replace('~^[ \t]*//.*\R?~m', '', $js);
    }
}
