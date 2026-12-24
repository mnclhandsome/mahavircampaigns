<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$privacy_url = base_url() . 'privacy-policy';
?>
<div id="mahavir-cookie-banner" role="dialog" aria-live="polite" aria-label="Cookie consent" aria-describedby="mahavir-cookie-banner-text">
    <div class="mahavir-cookie-banner-inner">
        <p class="mahavir-cookie-banner-text" id="mahavir-cookie-banner-text">
            When you visit this website, it may store or retrieve information on your browser, mostly in the form of cookies. This information might be about you, your preferences or your device, and it is mostly used to make the site work as you expect and to provide a better browsing experience.
            <a href="<?php echo $privacy_url; ?>">Read more</a>
        </p>
        <div class="mahavir-cookie-banner-actions">
            <button type="button" class="mahavir-cookie-btn mahavir-cookie-btn-primary" id="mahavir-cookie-accept">Accept All</button>
            <button type="button" class="mahavir-cookie-btn" id="mahavir-cookie-reject">Reject Optional</button>
            <button type="button" class="mahavir-cookie-btn" id="mahavir-cookie-customize">Customize</button>
        </div>
    </div>
</div>

<div id="mahavir-cookie-preferences" aria-hidden="true">
    <div class="mahavir-cookie-dialog" role="dialog" aria-modal="true" aria-labelledby="mahavir-cookie-preferences-title">
        <h2 id="mahavir-cookie-preferences-title">Cookie preferences</h2>
        <p>Choose which optional cookies and Google consent signals you want to allow. Necessary cookies stay on so lead forms and website features continue to work.</p>

        <div class="mahavir-cookie-option">
            <div>
                <h3>Necessary</h3>
                <p>Required for security, session handling, form submissions and storing your consent choice.</p>
            </div>
            <label class="mahavir-cookie-switch">
                <input type="checkbox" checked disabled>
                <span></span>
            </label>
        </div>

        <div class="mahavir-cookie-option">
            <div>
                <h3>Analytics</h3>
                <p>Helps us understand how the website is used so we can improve it.</p>
            </div>
            <label class="mahavir-cookie-switch">
                <input type="checkbox" id="consent-analytics">
                <span></span>
            </label>
        </div>

        <div class="mahavir-cookie-option">
            <div>
                <h3>Advertising storage</h3>
                <p>Allows advertising cookies used to measure and deliver ads.</p>
            </div>
            <label class="mahavir-cookie-switch">
                <input type="checkbox" id="consent-ad-storage">
                <span></span>
            </label>
        </div>

        <div class="mahavir-cookie-option">
            <div>
                <h3>Ad user data</h3>
                <p>Allows sending user data to Google for advertising measurement.</p>
            </div>
            <label class="mahavir-cookie-switch">
                <input type="checkbox" id="consent-ad-user-data">
                <span></span>
            </label>
        </div>

        <div class="mahavir-cookie-option">
            <div>
                <h3>Ad personalization</h3>
                <p>Allows personalized ads and remarketing based on your activity.</p>
            </div>
            <label class="mahavir-cookie-switch">
                <input type="checkbox" id="consent-ad-personalization">
                <span></span>
            </label>
        </div>

        <div class="mahavir-cookie-dialog-actions">
            <button type="button" class="mahavir-cookie-btn" id="mahavir-cookie-cancel">Cancel</button>
            <button type="button" class="mahavir-cookie-btn" id="mahavir-cookie-reject-prefs">Reject Optional</button>
            <button type="button" class="mahavir-cookie-btn" id="mahavir-cookie-accept-prefs">Accept All</button>
            <button type="button" class="mahavir-cookie-btn mahavir-cookie-btn-primary" id="mahavir-cookie-save">Save preferences</button>
        </div>
    </div>
</div>

<script src="<?php echo base_url(); ?>public/js/cookie-consent.js"></script>
