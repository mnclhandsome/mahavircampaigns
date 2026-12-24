(function (window, document) {
    'use strict';

    var STORAGE_KEY = 'mahavir_utm_source';
    var COOKIE_DAYS = 30;

    function sanitize(value) {
        return String(value || '')
            .replace(/[<>]/g, '')
            .trim()
            .slice(0, 255);
    }

    function readCookie(name) {
        var parts = ('; ' + document.cookie).split('; ' + name + '=');
        if (parts.length < 2) {
            return '';
        }
        try {
            return decodeURIComponent(parts.pop().split(';').shift());
        } catch (e) {
            return '';
        }
    }

    function writeCookie(name, value) {
        var expires = new Date();
        expires.setTime(expires.getTime() + COOKIE_DAYS * 24 * 60 * 60 * 1000);
        var cookie = name + '=' + encodeURIComponent(value) + '; expires=' + expires.toUTCString() + '; path=/; SameSite=Lax';
        if (window.location.protocol === 'https:') {
            cookie += '; Secure';
        }
        document.cookie = cookie;
    }

    function readStored() {
        var stored = '';
        try {
            stored = window.sessionStorage ? sessionStorage.getItem(STORAGE_KEY) || '' : '';
        } catch (e) {}
        if (!stored) {
            stored = readCookie(STORAGE_KEY);
        }
        return sanitize(stored);
    }

    function writeStored(value) {
        try {
            if (window.sessionStorage) {
                sessionStorage.setItem(STORAGE_KEY, value);
            }
        } catch (e) {}
        writeCookie(STORAGE_KEY, value);
    }

    function getQueryValue() {
        try {
            var params = new URLSearchParams(window.location.search);
            return sanitize(params.get('utm_source') || '');
        } catch (e) {
            var match = window.location.search.match(/[?&]utm_source=([^&]*)/);
            return match ? sanitize(decodeURIComponent(match[1].replace(/\+/g, ' '))) : '';
        }
    }

    function attachToForms(value) {
        var forms = document.getElementsByTagName('form');
        for (var i = 0; i < forms.length; i++) {
            var form = forms[i];
            var input = form.querySelector('input[name="utm_source"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'utm_source';
                form.appendChild(input);
            }
            input.value = value;
        }
    }

    var fromUrl = getQueryValue();
    var utmSource = fromUrl || readStored();
    if (fromUrl) {
        writeStored(fromUrl);
        utmSource = fromUrl;
    }

    window.mahavirUtmSource = utmSource;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            attachToForms(utmSource);
        });
    } else {
        attachToForms(utmSource);
    }
})(window, document);
