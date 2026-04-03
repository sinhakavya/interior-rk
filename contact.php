<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — RK Interiors | Get a Free Consultation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="32x32" href="./assets/images/favicon.png">
</head>

<body>

  <!-- TOP BAR -->
  <div class="topbar d-none d-md-flex">
    <span><i class="fas fa-phone-alt"></i> <a href="tel:+919167602851">+91 9167602851</a></span>
    <span class="sep">|</span>
    <span><i class="fas fa-envelope"></i> <a
        href="mailto:rkinteriors1987@gmail.com">rkinteriors1987@gmail.com</a></span>
    <span class="sep">|</span>
    <span><i class="fas fa-map-marker-alt"></i> 72-D, DDA Flats, Minto Road, New Delhi – 110002</span>
  </div>

  <!-- HEADER -->
  <header id="hdr">
    <a href="index.html" class="logo">
      <img src="./assets/images/logo.png" alt="RK Interiors" height="50" width="150">
    </a>
    <nav class="d-none d-lg-flex">
      <a href="index.html">Home</a>
      <a href="about.html">About</a>
      <a href="services.html">Services</a>
      <a href="portfolio.html">Portfolio</a>
      <a href="contact.php" class="active">Contact</a>
    </nav>
    <a href="tel:+919167602851" class="hdr-btn d-none d-lg-inline-block">Call Us</a>
    <button class="burger d-lg-none" id="burger" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </header>

  <!-- MOBILE NAV -->
  <nav class="mobile-nav" id="mobileNav">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="services.html">Services</a>
    <a href="portfolio.html">Portfolio</a>
    <a href="contact.php">Contact</a>
    <a href="tel:+919167602851"><i class="fas fa-phone-alt"></i> +91 9167602851</a>
  </nav>

  <!-- PAGE HERO -->
  <section class="page-hero">
    <h1>Get In <em>Touch</em></h1>
    <p>Let's discuss your project. Reach out for a free consultation and let's create something extraordinary together.
    </p>
  </section>

  <!-- BREADCRUMB -->
  <div class="breadcrumb">
    <a href="index.html">Home</a> / <span>Contact Us</span>
  </div>

  <!-- CONTENT SECTION -->
  <section class="sec">
    <div class="row g-5">
      <!-- Left Column - Contact Info -->
      <div class="col-12 col-lg-5 contact-body">
        <div class="sec-label">Contact Information</div>
        <h2 class="sec-title">Let's Create<br>Something <em>Beautiful</em></h2>
        <p>We'd love to hear about your project. Reach out for a free consultation and let's discuss how we can
          transform your space into something extraordinary.</p>
        <div class="cinfo-list">
          <div class="cinfo-item">
            <div class="cinfo-icon"><i class="fas fa-phone-alt"></i></div>
            <div class="cinfo-text">
              <small>Phone</small>
              <span>+91 9167602851 &nbsp;·&nbsp; +91 8209511600</span>
            </div>
          </div>
          <div class="cinfo-item">
            <div class="cinfo-icon"><i class="fas fa-envelope"></i></div>
            <div class="cinfo-text">
              <small>Email</small>
              <span>rkinteriors1987@gmail.com</span>
            </div>
          </div>
          <div class="cinfo-item">
            <div class="cinfo-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="cinfo-text">
              <small>Address</small>
              <span>72-D, DDA Flats, Mata Sundari Road,<br>Minto Road, New Delhi – 110002</span>
            </div>
          </div>
          <div class="cinfo-item">
            <div class="cinfo-icon"><i class="fas fa-clock"></i></div>
            <div class="cinfo-text">
              <small>Working Hours</small>
              <span>Monday - Saturday: 10:00 AM - 7:00 PM<br>Sunday: By Appointment</span>
            </div>
          </div>
        </div>
        <!-- Google Map -->
        <div class="mt-4">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.661201629163!2d77.226205!3d28.625317!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd0c2c7c8b6f%3A0x2c7c8b6f2c7c8b6f!2sMinto%20Road%2C%20New%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin"
            width="100%" height="200" style="border:0; filter: grayscale(30%);" allowfullscreen=""
            loading="lazy"></iframe>
        </div>
      </div>

      <!-- Right Column - Contact Form -->
      <div class="col-12 col-lg-7">
        <div class="sec-label">Send a Message</div>
        <h2 class="sec-title">Let's <em>Connect</em></h2>
        
        <!-- Message Alerts -->
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
          <?= htmlspecialchars($_GET['success']) ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
          <?= htmlspecialchars($_GET['error']) ?>
        </div>
        <?php endif; ?>
        
        <form id="contactForm" action="submit-enquiry.php" method="POST">
          <div class="row g-3">

            <!-- Name + Phone -->
            <div class="col-12 col-sm-6 ffield">
              <label>Full Name <span style="color: red;">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="col-12 col-sm-6 ffield">
              <label>Phone Number <span style="color: red;">*</span></label>
              <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
            </div>

            <!-- Email -->
            <div class="col-12 ffield">
              <label>Email Address</label>
              <input type="email" name="email" class="form-control" placeholder="Email Address">
            </div>

            <!-- Project Type + Budget Range -->
            <div class="col-12 col-sm-6 ffield">
              <label>Project Type</label>
              <select name="project_type" class="form-select">
                <option value="" disabled selected>Project Type</option>
                <option value="Residential">Residential</option>
                <option value="Commercial">Commercial</option>
                <option value="Office">Office</option>
                <option value="Hospitality">Hospitality</option>
              </select>
            </div>
            <div class="col-12 col-sm-6 ffield">
              <label>Budget Range</label>
              <select name="budget" class="form-select">
                <option value="" disabled selected>Budget Range</option>
                <option value="Under 5L">Under ₹5 Lakh</option>
                <option value="5-15L">₹5 – ₹15 Lakh</option>
                <option value="15-30L">₹15 – ₹30 Lakh</option>
                <option value="30L+">₹30 Lakh+</option>
              </select>
            </div>

            <!-- Services Needed - Chips -->
            <div class="col-12 ffield">
              <label>Services Needed</label>
              <div class="rk-chips-row" id="contactChipsRow">
                <span class="rk-chip" data-value="Interior Design">Interior Design</span>
                <span class="rk-chip" data-value="Furniture">Furniture</span>
                <span class="rk-chip" data-value="Turnkey">Turnkey</span>
                <span class="rk-chip" data-value="Civil Construction">Civil Construction</span>
                <span class="rk-chip" data-value="Commercial Spaces">Commercial Spaces</span>
              </div>
              <input type="hidden" name="services" id="servicesHidden">
            </div>

            <!-- Requirements -->
            <div class="col-12 ffield">
              <label>Your Requirements</label>
              <textarea name="message" class="form-control" placeholder="Your requirements..." rows="3"></textarea>
            </div>

            <!-- Submit -->
            <div class="col-12">
              <button type="submit" class="submit-btn" id="contactSubmitBtn">
                Send Enquiry <i class="fas fa-paper-plane ms-2"></i>
              </button>
            </div>

          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- FAQ SECTION -->
  <section class="sec sec-light" id="faq">
    <div class="sec-label">Common Questions</div>
    <h2 class="sec-title mb-5">Frequently Asked <em>Questions</em></h2>
    <div class="row g-4">
      <div class="col-12 col-lg-6">
        <div class="faq-item">
          <div class="faq-question">
            <span class="faq-icon"><i class="fas fa-question"></i></span>
            <h4>What is your design process like?</h4>
            <span class="faq-toggle"><i class="fas fa-plus"></i></span>
          </div>
          <div class="faq-answer">
            <p>Our design process follows 5 steps: Consultation, Concept Development, Design Presentation, Material
              Selection, and Project Execution with regular quality checks.</p>
          </div>
        </div>
        <div class="faq-item">
          <div class="faq-question">
            <span class="faq-icon"><i class="fas fa-question"></i></span>
            <h4>Do you offer free consultation?</h4>
            <span class="faq-toggle"><i class="fas fa-plus"></i></span>
          </div>
          <div class="faq-answer">
            <p>Yes, we offer a free initial consultation to understand your requirements, discuss your vision, and
              provide a preliminary estimate for your project.</p>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-6">
        <div class="faq-item">
          <div class="faq-question">
            <span class="faq-icon"><i class="fas fa-question"></i></span>
            <h4>What areas do you serve?</h4>
            <span class="faq-toggle"><i class="fas fa-plus"></i></span>
          </div>
          <div class="faq-answer">
            <p>We primarily serve Delhi NCR including New Delhi, Gurgaon, Noida, Faridabad, and Ghaziabad. For large
              projects, we also serve other major cities across India.</p>
          </div>
        </div>
        <div class="faq-item">
          <div class="faq-question">
            <span class="faq-icon"><i class="fas fa-question"></i></span>
            <h4>How long does a project typically take?</h4>
            <span class="faq-toggle"><i class="fas fa-plus"></i></span>
          </div>
          <div class="faq-answer">
            <p>Timeline varies by project scope. A residential apartment typically takes 4-8 weeks, while a complete
              home or office renovation may take 8-16 weeks.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA BAND -->
  <div class="cta-band">
    <h2>Ready to Transform<br><em>Your Space?</em></h2>
    <a href="#faq" class="btn-white">Have Questions?</a>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="row g-4 mb-4">
      <div class="col-12 col-md-6 col-lg-4 foot-about">
        <a href="index.html" class="logo text-decoration-none">
          <img src="./assets/images/logo.png" alt="RK Interiors" height="50" width="150">
        </a>
        <p class="mt-3">Creating elegant, functional, and timeless spaces since 1987.</p>
        <div class="socials mt-3">
          <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social"><i class="fab fa-pinterest-p"></i></a>
          <a href="#" class="social"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
      <div class="col-6 col-md-3 col-lg-2 foot-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About Us</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="portfolio.html">Portfolio</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-3 col-lg-2 foot-col">
        <h4>Services</h4>
        <ul>
          <li><a href="services.html">Interior Design</a></li>
          <li><a href="services.html">Civil Construction</a></li>
          <li><a href="services.html">Furniture Design</a></li>
          <li><a href="services.html">Turnkey Solutions</a></li>
          <li><a href="services.html">Commercial Spaces</a></li>
        </ul>
      </div>
      <div class="col-12 col-md-6 col-lg-4 foot-col foot-contact">
        <h4>Contact Us</h4>
        <p><i class="fas fa-phone-alt"></i> <a href="tel:+919167602851">+91 9167602851</a></p>
        <p><i class="fas fa-phone-alt"></i> <a href="tel:+918209511600">+91 8209511600</a></p>
        <p class="mt-3"><i class="fas fa-envelope"></i> <a
            href="mailto:rkinteriors1987@gmail.com">rkinteriors1987@gmail.com</a></p>
        <p class="mt-2"><i class="fas fa-map-marker-alt"></i> 72-D, DDA Flats, Mata Sundari Road,<br>Minto Road, New
          Delhi – 110002</p>
      </div>
    </div>
    <div class="foot-bottom">
      <span>&copy; <span id="year"></span> RK Interiors. All Rights Reserved.</span>
      <span>Designed for RK Interiors, New Delhi</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    document.getElementById('year').textContent = new Date().getFullYear();

    // FAQ Accordion functionality
    document.querySelectorAll('.faq-item').forEach(item => {
      const question = item.querySelector('.faq-question');
      question.addEventListener('click', () => {
        item.classList.toggle('active');
        const icon = item.querySelector('.faq-toggle i');
        if (item.classList.contains('active')) {
          icon.classList.remove('fa-plus');
          icon.classList.add('fa-times');
        } else {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-plus');
        }
      });
    });

    // Chips toggle and populate hidden input
    document.querySelectorAll('#contactChipsRow .rk-chip').forEach(chip => {
      chip.addEventListener('click', () => {
        chip.classList.toggle('active');
        // Update hidden input with selected services
        let selectedServices = [];
        document.querySelectorAll('#contactChipsRow .rk-chip.active').forEach(activeChip => {
          selectedServices.push(activeChip.getAttribute('data-value'));
        });
        document.getElementById('servicesHidden').value = selectedServices.join(', ');
      });
    });

    // Handle form submission - show loading state
    document.getElementById('contactForm').addEventListener('submit', function (e) {
      const submitBtn = document.getElementById('contactSubmitBtn');
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
      submitBtn.disabled = true;
      
      // Note: Form will submit normally, this just shows loading state
      // If there's an error and page doesn't redirect, we'll re-enable after 5 seconds
      setTimeout(() => {
        if (submitBtn.disabled) {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }
      }, 5000);
    });
  </script>
</body>

</html>