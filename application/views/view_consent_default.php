<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!-- Google Consent Mode v2 defaults: must run before GTM / Google tags -->
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
(function () {
    var COOKIE_NAME = 'mahavir_cookie_consent';
    var denied = {
        ad_storage: 'denied',
        analytics_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        personalization_storage: 'denied',
        functionality_storage: 'granted',
        security_storage: 'granted'
    };

    gtag('consent', 'default', denied);
    gtag('set', 'ads_data_redaction', true);
    gtag('set', 'url_passthrough', true);

    function readCookie(name) {
        var parts = ('; ' + document.cookie).split('; ' + name + '=');
        if (parts.length < 2) {
            return null;
        }
        return parts.pop().split(';').shift();
    }

    function asConsent(value) {
        return value === 'granted' ? 'granted' : 'denied';
    }

    try {
        var raw = readCookie(COOKIE_NAME);
        if (!raw && window.localStorage) {
            raw = localStorage.getItem(COOKIE_NAME);
        }
        if (!raw) {
            return;
        }
        var stored = JSON.parse(decodeURIComponent(raw));
        if (!stored || stored.version !== 2) {
            return;
        }
        var updated = {
            ad_storage: asConsent(stored.ad_storage),
            analytics_storage: asConsent(stored.analytics_storage),
            ad_user_data: asConsent(stored.ad_user_data),
            ad_personalization: asConsent(stored.ad_personalization),
            personalization_storage: asConsent(stored.analytics_storage),
            functionality_storage: 'granted',
            security_storage: 'granted'
        };
        gtag('consent', 'update', updated);
        gtag('set', 'ads_data_redaction', updated.ad_storage !== 'granted');
        window.mahavirConsentState = updated;
    } catch (e) {}
})();
</script>
