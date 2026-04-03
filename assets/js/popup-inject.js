/* =============================================
   RK Interiors — popup-inject.js
   Drop this file in: /assets/js/popup-inject.js
   Then add ONE line before </body> on any page:
   <script src="assets/js/popup-inject.js"></script>
   ============================================= */

(function () {

  /* ── Skip popup on contact page ── */
  if (window.location.pathname.includes('contact')) return;

  /* ══════════════════════════════════════
     1. INJECT CSS
  ══════════════════════════════════════ */
  var style = document.createElement('style');
  style.textContent = `
    .rk-popup-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.72);
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      z-index: 99999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.35s ease, visibility 0.35s ease;
    }
    .rk-popup-overlay.rk-active {
      opacity: 1;
      visibility: visible;
    }
    .rk-popup {
      display: flex;
      width: 100%;
      max-width: 820px;
      border-radius: 8px;
      overflow: hidden;
      transform: translateY(30px) scale(0.97);
      transition: transform 0.4s cubic-bezier(.22,.68,0,1.2), opacity 0.35s ease;
      opacity: 0;
      font-family: 'DM Sans', sans-serif;
    }
    .rk-popup-overlay.rk-active .rk-popup {
      transform: translateY(0) scale(1);
      opacity: 1;
    }
    .rk-popup-left {
      background: #123B59;
      width: 280px;
      flex-shrink: 0;
      padding: 36px 28px 32px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .rk-popup-left::before {
      content: '';
      position: absolute;
      top: -60px; right: -60px;
      width: 180px; height: 180px;
      border-radius: 50%;
      background: rgba(255,255,255,0.04);
      pointer-events: none;
    }
    .rk-popup-left::after {
      content: '';
      position: absolute;
      bottom: -40px; left: -40px;
      width: 140px; height: 140px;
      border-radius: 50%;
      background: rgba(255,255,255,0.04);
      pointer-events: none;
    }
    .rk-popup-left-top { position: relative; z-index: 1; }
    .rk-popup-eyebrow {
      font-size: 9px;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: rgba(138,192,231,0.85);
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .rk-popup-eyebrow::before {
      content: '';
      display: block;
      width: 20px;
      height: 1.5px;
      background: rgba(138,192,231,0.6);
      flex-shrink: 0;
    }
    .rk-popup-heading {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: #fff;
      line-height: 1.22;
      margin: 0 0 14px;
    }
    .rk-popup-heading em {
      font-style: italic;
      color: #8AC0E7;
    }
    .rk-popup-subtext {
      font-size: 12.5px;
      color: rgba(255,255,255,0.55);
      line-height: 1.75;
      margin: 0;
      font-weight: 300;
    }
    .rk-popup-stats {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      gap: 10px;
      border-top: 1px solid rgba(255,255,255,0.08);
      padding-top: 22px;
      margin-top: 28px;
    }
    .rk-popup-stat {
      display: flex;
      align-items: baseline;
      gap: 6px;
    }
    .rk-popup-stat strong {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      color: #fff;
    }
    .rk-popup-stat span {
      font-size: 11px;
      color: rgba(255,255,255,0.35);
      letter-spacing: 0.4px;
    }
    .rk-popup-right {
      background: #f4f7fa;
      flex: 1;
      padding: 32px 28px 26px;
      position: relative;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    .rk-popup-close {
      position: absolute;
      top: 14px; right: 16px;
      width: 30px; height: 30px;
      border-radius: 50%;
      background: rgba(18,59,89,0.08);
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      color: #123B59;
      line-height: 1;
      transition: background 0.2s;
      font-family: inherit;
      z-index: 2;
    }
    .rk-popup-close:hover { background: rgba(18,59,89,0.18); }
    .rk-popup-form-title {
      font-family: 'Playfair Display', serif;
      font-size: 15px;
      font-weight: 600;
      color: #123B59;
      margin: 0 0 18px;
      padding-right: 36px;
      line-height: 1.4;
    }
    .rk-form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 10px;
    }
    .rk-input {
      background: #fff;
      border: 1.5px solid #dde5ed;
      color: #0d1b2a;
      padding: 11px 14px;
      font-family: 'DM Sans', sans-serif;
      font-size: 12.5px;
      font-weight: 300;
      border-radius: 5px;
      outline: none;
      transition: border-color 0.2s;
      width: 100%;
      box-sizing: border-box;
    }
    .rk-input:focus { border-color: #2976B0; }
    .rk-input::placeholder { color: #a0b4c2; }
    .rk-input.rk-input-full { grid-column: 1 / -1; }
    .rk-input.rk-error { border-color: #e24b4a; }
    .rk-select {
      background: #fff;
      border: 1.5px solid #dde5ed;
      color: #0d1b2a;
      padding: 11px 32px 11px 14px;
      font-family: 'DM Sans', sans-serif;
      font-size: 12.5px;
      font-weight: 300;
      border-radius: 5px;
      outline: none;
      transition: border-color 0.2s;
      cursor: pointer;
      appearance: none;
      -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23123B59' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      width: 100%;
      box-sizing: border-box;
    }
    .rk-select:focus { border-color: #2976B0; }
    .rk-chips-label {
      font-size: 9px;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: #7a96aa;
      margin: 4px 0 8px;
      font-weight: 500;
    }
    .rk-chips-row {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin-bottom: 10px;
    }
    .rk-chip {
      padding: 6px 13px;
      border: 1.5px solid #c5d8e8;
      border-radius: 20px;
      font-size: 11.5px;
      color: #2c5f80;
      background: #fff;
      cursor: pointer;
      transition: all 0.18s ease;
      font-family: 'DM Sans', sans-serif;
      user-select: none;
      -webkit-user-select: none;
    }
    .rk-chip:hover { border-color: #2976B0; color: #123B59; background: #eaf4fc; }
    .rk-chip.rk-chip-selected { background: #123B59; border-color: #123B59; color: #fff; }
    .rk-textarea {
      background: #fff;
      border: 1.5px solid #dde5ed;
      color: #0d1b2a;
      padding: 11px 14px;
      font-family: 'DM Sans', sans-serif;
      font-size: 12.5px;
      font-weight: 300;
      border-radius: 5px;
      outline: none;
      resize: vertical;
      min-height: 72px;
      width: 100%;
      margin-bottom: 14px;
      transition: border-color 0.2s;
      box-sizing: border-box;
    }
    .rk-textarea:focus { border-color: #2976B0; }
    .rk-textarea::placeholder { color: #a0b4c2; }
    .rk-submit-btn {
      background: #123B59;
      color: #fff;
      border: none;
      padding: 14px 24px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 0.4px;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
      transition: background 0.22s, transform 0.15s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
    }
    .rk-submit-btn:hover { background: #0d2c44; transform: translateY(-1px); }
    .rk-submit-btn:active { transform: translateY(0); }
    .rk-popup-note {
      text-align: center;
      font-size: 10.5px;
      color: #a0b4c2;
      margin: 10px 0 0;
    }
    .rk-success-state {
      display: none;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      flex: 1;
      gap: 14px;
      padding: 20px 0;
    }
    .rk-success-icon {
      width: 56px; height: 56px;
      background: #123B59;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .rk-success-title {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 600;
      color: #123B59;
      margin: 0;
    }
    .rk-success-msg {
      font-size: 13px;
      color: #7a96aa;
      margin: 0;
      line-height: 1.7;
      font-weight: 300;
    }

    /* ── MOBILE ── */
    @media (max-width: 640px) {
      .rk-popup {
        flex-direction: column;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 10px;
      }
      .rk-popup::-webkit-scrollbar { display: none; }
      .rk-popup { scrollbar-width: none; }
      .rk-popup-left {
        width: 100%;
        padding: 24px 20px 20px;
      }
      .rk-popup-heading { font-size: 22px; }
      .rk-popup-stats {
        flex-direction: row;
        flex-wrap: wrap;
        border-top: 1px solid rgba(255,255,255,0.08);
        padding-top: 16px;
        margin-top: 16px;
        gap: 12px 20px;
      }
      .rk-popup-right { padding: 22px 18px 20px; }
      .rk-form-row { grid-template-columns: 1fr; }
      .rk-input.rk-input-full { grid-column: auto; }
    }
  `;
  document.head.appendChild(style);

  /* ══════════════════════════════════════
     2. INJECT HTML
  ══════════════════════════════════════ */
  var html = `
    <div class="rk-popup-overlay" id="rkPopupOverlay">
      <div class="rk-popup" id="rkPopup">

        <div class="rk-popup-left">
          <div class="rk-popup-left-top">
            <div class="rk-popup-eyebrow">Free Consultation</div>
            <h2 class="rk-popup-heading">Transform<br>Your <em>Dream<br>Space</em></h2>
            <p class="rk-popup-subtext">Book a free consultation and get a personalised quote within 24 hours.</p>
          </div>
          <div class="rk-popup-stats">
            <div class="rk-popup-stat"><strong>200+</strong><span>Projects Completed</span></div>
            <div class="rk-popup-stat"><strong>150+</strong><span>Happy Clients</span></div>
            <div class="rk-popup-stat"><strong>35+</strong><span>Years Experience</span></div>
          </div>
        </div>

        <div class="rk-popup-right">
          <button class="rk-popup-close" id="rkPopupClose" aria-label="Close">&#x2715;</button>

          <div id="rkFormState">
            <p class="rk-popup-form-title">Get a Free Quote — Tell us about your project</p>

            <div class="rk-form-row">
              <input class="rk-input" type="text"  id="rkName"  placeholder="Full Name" required>
              <input class="rk-input" type="tel"   id="rkPhone" placeholder="Phone Number" required>
            </div>
            <div class="rk-form-row">
              <input class="rk-input rk-input-full" type="email" id="rkEmail" placeholder="Email Address">
            </div>
            <div class="rk-form-row">
              <select class="rk-select" id="rkProjectType">
                <option value="" disabled selected>Project Type</option>
                <option value="Residential">Residential</option>
                <option value="Commercial">Commercial</option>
                <option value="Office">Office</option>
                <option value="Hospitality">Hospitality</option>
              </select>
              <select class="rk-select" id="rkBudget">
                <option value="" disabled selected>Budget Range</option>
                <option value="Under 5L">Under ₹5 Lakh</option>
                <option value="5-15L">₹5 – ₹15 Lakh</option>
                <option value="15-30L">₹15 – ₹30 Lakh</option>
                <option value="30L+">₹30 Lakh+</option>
              </select>
            </div>

            <p class="rk-chips-label">Services Needed</p>
            <div class="rk-chips-row" id="rkChipsRow">
              <span class="rk-chip" data-value="Interior Design">Interior Design</span>
              <span class="rk-chip" data-value="Furniture">Furniture</span>
              <span class="rk-chip" data-value="Turnkey">Turnkey</span>
              <span class="rk-chip" data-value="Civil Construction">Civil Construction</span>
              <span class="rk-chip" data-value="Commercial Spaces">Commercial Spaces</span>
            </div>

            <textarea class="rk-textarea" id="rkMessage" placeholder="Your requirements..." rows="3"></textarea>

            <button class="rk-submit-btn" id="rkSubmitBtn">
              Send Enquiry
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                <path d="M2 7h10M8 3l4 4-4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
            <p class="rk-popup-note">We respect your privacy. No spam, ever.</p>
          </div>

          <div class="rk-success-state" id="rkSuccessState">
            <div class="rk-success-icon">
              <svg viewBox="0 0 24 24" fill="none" width="26" height="26">
                <path d="M5 13l4 4L19 7" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <h3 class="rk-success-title">Enquiry Sent!</h3>
            <p class="rk-success-msg">Thank you for reaching out.<br>Our team will contact you within 24 hours.</p>
          </div>
        </div>

      </div>
    </div>
  `;

  var wrapper = document.createElement('div');
  wrapper.innerHTML = html;
  document.body.appendChild(wrapper);

  /* ══════════════════════════════════════
     3. LOGIC
  ══════════════════════════════════════ */
  var overlay = document.getElementById('rkPopupOverlay');
  var closeBtn = document.getElementById('rkPopupClose');
  var chips = document.querySelectorAll('#rkChipsRow .rk-chip');
  var submitBtn = document.getElementById('rkSubmitBtn');
  var formState = document.getElementById('rkFormState');
  var successState = document.getElementById('rkSuccessState');

  function openPopup() {
    overlay.classList.add('rk-active');
    document.body.style.overflow = 'hidden';
  }

  function closePopup() {
    overlay.classList.remove('rk-active');
    document.body.style.overflow = '';
  }

  /* Auto-open after 5 seconds */
  setTimeout(openPopup, 5000);

  closeBtn.addEventListener('click', closePopup);

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closePopup();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closePopup();
  });

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chip.classList.toggle('rk-chip-selected');
    });
  });

  function getSelectedServices() {
    var selected = [];
    chips.forEach(function (chip) {
      if (chip.classList.contains('rk-chip-selected')) {
        selected.push(chip.getAttribute('data-value'));
      }
    });
    return selected.join(', ');
  }

  submitBtn.addEventListener('click', function () {
    var name = document.getElementById('rkName');
    var phone = document.getElementById('rkPhone');
    var valid = true;

    [name, phone].forEach(function (field) {
      field.classList.remove('rk-error');
      if (!field.value.trim()) {
        field.classList.add('rk-error');
        valid = false;
      }
    });

    if (!valid) return;

    // Disable submit button to prevent double submission
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>Sending...</span>';

    var formData = new FormData();
    formData.append('name', name.value.trim());
    formData.append('phone', phone.value.trim());
    formData.append('email', document.getElementById('rkEmail').value.trim());
    formData.append('project_type', document.getElementById('rkProjectType').value);
    formData.append('budget', document.getElementById('rkBudget').value);
    formData.append('services', getSelectedServices());
    formData.append('message', document.getElementById('rkMessage').value.trim());

    // Send to submit-enquiry.php
    fetch('submit-enquiry.php', {
      method: 'POST',
      body: formData
    })
      .then(response => {
        // Check if redirect happened (success or error)
        if (response.redirected) {
          // If redirected, it means the form was processed
          showSuccess();
        } else {
          // Check response text
          return response.text();
        }
      })
      .then(data => {
        // If we got here and data exists, check if it contains success indicators
        if (data && (data.includes('success') || data.includes('Thank you'))) {
          showSuccess();
        } else if (data && !showSuccessCalled) {
          alert('Something went wrong. Please try again.');
          resetSubmitButton();
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Unable to send enquiry. Please try again.');
        resetSubmitButton();
      });

    function resetSubmitButton() {
      submitBtn.disabled = false;
      submitBtn.innerHTML = 'Send Enquiry <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M8 3l4 4-4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }
  });

  function showSuccess() {
    formState.style.display = 'none';
    successState.style.display = 'flex';

    // Close popup after 3 seconds
    setTimeout(function () {
      closePopup();
      // Reset form for next time
      setTimeout(function () {
        formState.style.display = 'block';
        successState.style.display = 'none';
        document.getElementById('rkName').value = '';
        document.getElementById('rkPhone').value = '';
        document.getElementById('rkEmail').value = '';
        document.getElementById('rkProjectType').value = '';
        document.getElementById('rkBudget').value = '';
        document.getElementById('rkMessage').value = '';
        chips.forEach(function (chip) {
          chip.classList.remove('rk-chip-selected');
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Send Enquiry <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M2 7h10M8 3l4 4-4 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
      }, 500);
    }, 3000);
  }

})();