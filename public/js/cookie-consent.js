(function (window, document) {
    'use strict';

    var COOKIE_NAME = 'mahavir_cookie_consent';
    var COOKIE_DAYS = 180;
    var banner = document.getElementById('mahavir-cookie-banner');
    var prefs = document.getElementById('mahavir-cookie-preferences');

    if (!banner || !prefs) {
        return;
    }

    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };

    function asConsent(value) {
        return value === true || value === 'granted' ? 'granted' : 'denied';
    }

    function defaultState() {
        return {
            version: 2,
            necessary: true,
            ad_storage: 'denied',
            analytics_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied'
        };
    }

    function allGrantedState() {
        return {
            version: 2,
            necessary: true,
            ad_storage: 'granted',
            analytics_storage: 'granted',
            ad_user_data: 'granted',
            ad_personalization: 'granted'
        };
    }

    function readStored() {
        var raw = null;
        var parts = ('; ' + document.cookie).split('; ' + COOKIE_NAME + '=');
        if (parts.length === 2) {
            raw = parts.pop().split(';').shift();
        }
        if (!raw) {
            try {
                raw = window.localStorage ? localStorage.getItem(COOKIE_NAME) : null;
            } catch (e) {
                raw = null;
            }
        }
        if (!raw) {
            return null;
        }
        try {
            var stored = JSON.parse(decodeURIComponent(raw));
            if (!stored || stored.version !== 2) {
                return null;
            }
            return {
                version: 2,
                necessary: true,
                ad_storage: asConsent(stored.ad_storage),
                analytics_storage: asConsent(stored.analytics_storage),
                ad_user_data: asConsent(stored.ad_user_data),
                ad_personalization: asConsent(stored.ad_personalization)
            };
        } catch (e) {
            return null;
        }
    }

    function writeStored(state) {
        var encoded = encodeURIComponent(JSON.stringify(state));
        var expires = new Date();
        expires.setTime(expires.getTime() + COOKIE_DAYS * 24 * 60 * 60 * 1000);
        var cookie = COOKIE_NAME + '=' + encoded + '; expires=' + expires.toUTCString() + '; path=/; SameSite=Lax';
        if (window.location.protocol === 'https:') {
            cookie += '; Secure';
        }
        document.cookie = cookie;
        try {
            if (window.localStorage) {
                localStorage.setItem(COOKIE_NAME, encoded);
            }
        } catch (e) {}
    }

    function expireCookie(name) {
        document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; SameSite=Lax';
        document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + window.location.hostname + '; SameSite=Lax';
    }

    function clearOptionalCookies(state) {
        var cookies = document.cookie ? document.cookie.split(';') : [];
        cookies.forEach(function (part) {
            var name = part.split('=')[0].replace(/^\s+/, '');
            if (!name) {
                return;
            }
            var analyticsCookie = /^(_ga|_gid|_gat|_gcl_au)/.test(name);
            var adsCookie = /^(_gcl_|_fbp|_fbc|IDE|test_cookie)/.test(name);
            if (state.analytics_storage !== 'granted' && analyticsCookie) {
                expireCookie(name);
            }
            if (state.ad_storage !== 'granted' && adsCookie) {
                expireCookie(name);
            }
        });
    }

    function applyConsent(state, persist) {
        var update = {
            ad_storage: asConsent(state.ad_storage),
            analytics_storage: asConsent(state.analytics_storage),
            ad_user_data: asConsent(state.ad_user_data),
            ad_personalization: asConsent(state.ad_personalization),
            personalization_storage: asConsent(state.analytics_storage),
            functionality_storage: 'granted',
            security_storage: 'granted'
        };

        window.gtag('consent', 'update', update);
        window.gtag('set', 'ads_data_redaction', update.ad_storage !== 'granted');
        window.mahavirConsentState = update;

        window.dataLayer.push({
            event: 'cookie_consent_update',
            ad_storage: update.ad_storage,
            analytics_storage: update.analytics_storage,
            ad_user_data: update.ad_user_data,
            ad_personalization: update.ad_personalization
        });

        if (persist) {
            writeStored({
                version: 2,
                necessary: true,
                ad_storage: update.ad_storage,
                analytics_storage: update.analytics_storage,
                ad_user_data: update.ad_user_data,
                ad_personalization: update.ad_personalization,
                updated_at: new Date().toISOString()
            });
        }

        clearOptionalCookies(update);
        syncPreferenceInputs(update);
    }

    function showBanner() {
        banner.classList.add('is-visible');
        document.body.classList.add('mahavir-cookie-banner-open');
    }

    function hideBanner() {
        banner.classList.remove('is-visible');
        document.body.classList.remove('mahavir-cookie-banner-open');
    }

    function openPreferences() {
        var current = readStored() || defaultState();
        syncPreferenceInputs(current);
        prefs.classList.add('is-visible');
        prefs.setAttribute('aria-hidden', 'false');
    }

    function closePreferences() {
        prefs.classList.remove('is-visible');
        prefs.setAttribute('aria-hidden', 'true');
    }

    function syncPreferenceInputs(state) {
        setChecked('consent-analytics', state.analytics_storage === 'granted');
        setChecked('consent-ad-storage', state.ad_storage === 'granted');
        setChecked('consent-ad-user-data', state.ad_user_data === 'granted');
        setChecked('consent-ad-personalization', state.ad_personalization === 'granted');
    }

    function setChecked(id, checked) {
        var input = document.getElementById(id);
        if (input) {
            input.checked = !!checked;
        }
    }

    function isChecked(id) {
        var input = document.getElementById(id);
        return !!(input && input.checked);
    }

    function saveCustomPreferences() {
        applyConsent({
            ad_storage: isChecked('consent-ad-storage') ? 'granted' : 'denied',
            analytics_storage: isChecked('consent-analytics') ? 'granted' : 'denied',
            ad_user_data: isChecked('consent-ad-user-data') ? 'granted' : 'denied',
            ad_personalization: isChecked('consent-ad-personalization') ? 'granted' : 'denied'
        }, true);
        hideBanner();
        closePreferences();
    }

    document.getElementById('mahavir-cookie-accept').addEventListener('click', function () {
        applyConsent(allGrantedState(), true);
        hideBanner();
        closePreferences();
    });

    document.getElementById('mahavir-cookie-reject').addEventListener('click', function () {
        applyConsent(defaultState(), true);
        hideBanner();
        closePreferences();
    });

    document.getElementById('mahavir-cookie-customize').addEventListener('click', function () {
        openPreferences();
    });

    document.getElementById('mahavir-cookie-save').addEventListener('click', function () {
        saveCustomPreferences();
    });

    var acceptPrefs = document.getElementById('mahavir-cookie-accept-prefs');
    if (acceptPrefs) {
        acceptPrefs.addEventListener('click', function () {
            applyConsent(allGrantedState(), true);
            hideBanner();
            closePreferences();
        });
    }

    var rejectPrefs = document.getElementById('mahavir-cookie-reject-prefs');
    if (rejectPrefs) {
        rejectPrefs.addEventListener('click', function () {
            applyConsent(defaultState(), true);
            hideBanner();
            closePreferences();
        });
    }

    document.getElementById('mahavir-cookie-cancel').addEventListener('click', function () {
        closePreferences();
        if (!readStored()) {
            showBanner();
        }
    });

    prefs.addEventListener('click', function (event) {
        if (event.target === prefs) {
            closePreferences();
            if (!readStored()) {
                showBanner();
            }
        }
    });

    var settingsLinks = document.querySelectorAll('.mahavir-cookie-settings-link');
    for (var i = 0; i < settingsLinks.length; i++) {
        settingsLinks[i].addEventListener('click', function (event) {
            event.preventDefault();
            openPreferences();
        });
    }

    window.MahavirConsent = {
        openPreferences: openPreferences,
        getState: function () {
            return readStored() || defaultState();
        }
    };

    var stored = readStored();
    if (stored) {
        applyConsent(stored, false);
        hideBanner();
    } else {
        applyConsent(defaultState(), false);
        showBanner();
    }
})(window, document);
