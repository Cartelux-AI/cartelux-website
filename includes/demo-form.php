<section class="demo-form-section">
  <div class="demo-form-col demo-form-col--info">
    <p class="demo-form-quote">Leave your details and our team will be in touch to show you how Cartelux would run demand across your dealer network.</p>
  </div>

  <div class="demo-form-col demo-form-col--form">
    <h2>Book a demo</h2>

    <form id="demo-form" novalidate>
      <div class="form-field">
        <label for="demo-first-name">First Name*</label>
        <input type="text" id="demo-first-name" name="firstName" required autocomplete="given-name">
      </div>

      <div class="form-field">
        <label for="demo-last-name">Last Name*</label>
        <input type="text" id="demo-last-name" name="lastName" required autocomplete="family-name">
      </div>

      <div class="form-field">
        <label for="demo-email">Work email*</label>
        <input type="email" id="demo-email" name="companyEmail" required autocomplete="email">
      </div>
      <div class="form-field">
        <label for="demo-company">Company*</label>
        <input type="text" id="demo-company" name="company" required autocomplete="organization">
      </div>
      <div class="form-field">
        <label for="demo-role">Role*</label>
        <input type="text" id="demo-role" name="role" required autocomplete="organization-title">
      </div>
      <div class="form-field">
        <label for="demo-network">Network size (number of dealers)</label>
        <select id="demo-network" name="networkSize">
          <option value="">Select</option>
          <option>1 to 9</option>
          <option>10 to 49</option>
          <option>50 to 199</option>
          <option>200+</option>
        </select>
      </div>
      <div class="form-field">
        <label for="demo-country">Country*</label>
        <input type="text" id="demo-country" name="country" required autocomplete="country-name">
      </div>

      <div class="form-field">
        <label for="demo-phone">Phone</label>
        <input type="tel" id="demo-phone" name="phone" autocomplete="tel">
      </div>

      <p class="demo-form-consent">By submitting, you agree that Cartelux may contact you about this request. See our <a href="/privacy-policy">Privacy Policy</a>.</p>
      <div class="cf-turnstile" data-sitekey="0x4AAAAAAE7jrwvczx7bc8uZ"></div>
      <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

      <button type="submit" class="demo-form-submit">
        <span class="demo-form-submit-label">BOOK A DEMO</span>
      </button>
    </form>

    <p class="demo-form-message" role="status" aria-live="polite" hidden></p>
  </div>
</section>
