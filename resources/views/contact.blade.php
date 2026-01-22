@include('components.header') 
  <style>
    .contact-page {
      font-family: 'DM Sans', 'Montserrat', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      color: #1a1a1a;
    }
    .contact-hero {
      position: relative;
      background: linear-gradient(180deg, rgba(110,126,29,0.08), rgba(110,126,29,0.02));
      overflow: hidden;
    }
    .contact-hero .pattern {
      position: absolute;
      inset: 0;
      background-image: url("{{ asset('assets/frontend/images/header-pattern.png') }}");
      background-repeat: repeat;
      opacity: 0.08;
      pointer-events: none;
    }
    .contact-hero .content {
      position: relative;
      padding: 60px 0 30px 0;
      text-align: center;
    }
    .contact-hero h1 {
      font-weight: 800;
      font-size: 42px;
      margin-bottom: 10px;
      color: #101828;
    }
    .contact-hero p {
      font-size: 16px;
      color: #475467;
      max-width: 720px;
      margin: 0 auto;
    }
    .contact-section {
      padding: 0px 0 50px 0;
    }

    .container {
    margin-top: 40px;
}
    .contact-card {
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid rgba(16,24,40,0.06);
      box-shadow: 0 8px 24px rgba(16,24,40,0.06);
    }
    .contact-card .card-body {
      padding: 28px;
    }
    .contact-heading {
      color: #6E7E1D;
      font-size: 28px;
      font-weight: 800;
      margin-bottom: 8px;
    }
    .contact-subheading {
      color: #475467;
      margin-bottom: 24px;
    }
    .contact-page .form-label {
      font-weight: 600;
      color: #344054;
    }
    .contact-page .form-control {
      border-radius: 10px;
      border: 1.5px solid #e4e7ec;
      padding: 10px 12px;
    }
    .contact-page .form-control:focus {
      border-color: #6E7E1D;
      box-shadow: 0 0 0 4px rgba(110,126,29,0.12);
    }
    .contact-page .input-group-text {
      background: #f2f4f7;
      border: 1.5px solid #e4e7ec;
      color: #6E7E1D;
      border-right: 0;
      border-radius: 10px 0 0 10px;
    }
    .contact-page .input-group .form-control {
      border-left: 0;
      border-radius: 0 10px 10px 0;
    }
    .btn-contact {
      background: #6E7E1D;
      color: #fff;
      border-radius: 999px;
      padding: 12px 22px;
      font-weight: 700;
      letter-spacing: .2px;
      border: 2px solid #6E7E1D;
      transition: all .25s ease;
    }
    .btn-contact:hover {
      background: #fff;
      color: #6E7E1D;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(110,126,29,0.22);
    }
    .info-tile {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 14px 14px;
      border-radius: 12px;
      border: 1px solid rgba(16,24,40,0.06);
      background: #fff;
    }
    .info-icon {
      width: 42px;
      height: 42px;
      min-width: 42px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #6E7E1D;
      background: rgba(110,126,29,0.10);
    }
    .info-tile h6 { margin: 0; font-weight: 700; color: #101828; }
    .info-tile p { margin: 2px 0 0 0; color: #475467; font-size: 14px; }
    .social-list a {
      width: 40px;
      height: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      border: 1px solid rgba(110,126,29,0.35);
      color: #6E7E1D;
      margin-right: 8px;
      transition: all .2s ease;
    }
    .social-list a:hover { background: #6E7E1D; color: #fff; }
    .note {
      font-size: 12px;
      color: #667085;
    }
    @media (max-width: 991px) {
      .contact-hero .content { padding: 36px 0 20px 0; }
      .contact-hero h1 { font-size: 32px; }
    }
  </style>

  <div class="contact-page">
    <section class="contact-hero">
      <div class="pattern"></div>
      <div class="content container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Share your query and our team will respond within 1–2 business days.</p>
      </div>
    </section>

    <section class="contact-section">
      <div class="container">
        <div class="row g-4 align-items-stretch">
          <div class="col-lg-7">
            <div class="contact-card h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div>
                    <div class="contact-heading">Let's chat</div>
                    <div class="contact-subheading">Tell us about your project or question.</div>
                  </div>
                  <!--<img src="{{ asset('assets/frontend/images/contact-us-img.jpeg') }}" alt="Contact" class="d-none d-md-block rounded" style="width: 120px; height: 80px; object-fit: cover;">-->
                </div>
                <form method="post" action="{{ route('contact.submit') }}">
                  @csrf
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="name">Full Name</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input id="name" name="name" type="text" class="form-control" placeholder="Jane Doe">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="email">Email</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input id="email" name="email" type="email" class="form-control" placeholder="jane@example.com">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="phone">Phone</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input id="phone" name="phone" type="text" class="form-control" placeholder="+1 (555) 000-0000">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="subject">Subject</label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-chat-left-text"></i></span>
                        <input id="subject" name="subject" type="text" class="form-control" placeholder="How can we help?">
                      </div>
                    </div>
                    <div class="col-12">
                      <label class="form-label" for="message">Message</label>
                      <textarea id="message" name="message" rows="4" class="form-control" placeholder="Write your message..."></textarea>
                    </div>
                    <div class="col-12 d-flex align-items-center justify-content-between mt-1">
                      <span class="note">By submitting, you agree to our terms and privacy policy.</span>
                      <button type="submit" class="btn btn-contact">Send Message</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="contact-card h-100">
              <div class="card-body">
                <div class="mb-3">
                  <div class="contact-heading">Get in touch</div>
                  <div class="contact-subheading">Reach us via email, phone, or visit our office.</div>
                </div>
                <div class="vstack gap-3">
                  <div class="info-tile">
                    <div class="info-icon"><i class="bi bi-envelope"></i></div>
                    <div>
                      <h6>Email</h6>
                      <p>info@builderstreat.ca</p>
                    </div>
                  </div>
                  <div class="info-tile">
                    <div class="info-icon"><i class="bi bi-telephone"></i></div>
                    <div>
                      <h6>Phone</h6>
                      <p>+1 (000) 000-0000</p>
                    </div>
                  </div>
                  <div class="info-tile">
                    <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                    <div>
                      <h6>Address</h6>
                      <p>San Francisco, California</p>
                    </div>
                  </div>
                </div>
                <hr class="my-4">
                <div>
                  <div class="fw-bold mb-2">Follow us</div>
                  <div class="social-list">
                    <a href="https://www.facebook.com/builderstreatsolutions/" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/builderstreatsolutions/" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <!--<a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>-->
                    <a href="https://www.linkedin.com/company/builderstreat-solutions-inc/" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@include('components.footer')