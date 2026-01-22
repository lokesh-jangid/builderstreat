{{-- resources/views/terms-and-conditions.blade.php --}}

@include('components.header')

<style>
    .terms-container {
        max-width: 100%;
        margin-top: 50px;
        padding: 40px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.7;
        color: #333;
    }

    .terms-container h1 {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        color: #6E7E1D;
        margin-bottom: 30px;
        border-bottom: 2px solid #eee;
        padding-bottom: 15px;
    }

    .terms-container h3 {
        font-size: 1.3rem;
        margin-top: 25px;
        margin-bottom: 10px;
        color: #6E7E1D;
        font-weight: 600;
    }

    .terms-container p, 
    .terms-container ul {
        font-size: 1rem;
        color: #555;
    }

    .terms-container ul {
        padding-left: 20px;
    }

    .terms-container ul li {
        margin-bottom: 8px;
    }

    .terms-container a {
        color: #6E7E1D;
        text-decoration: none;
        font-weight: 500;
    }

    .terms-container a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .terms-container {
            padding: 20px;
        }
        .terms-container h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="terms-container">
    <h1>Terms & Conditions</h1>
    <p>Welcome to <strong>Builderstreat</strong>. By accessing and using our website, you agree to comply with and be bound by the following Terms & Conditions. Please read them carefully before using our services.</p>

    <h3>1. Acceptance of Terms</h3>
    <p>By using our website and services, you confirm that you accept these Terms & Conditions and agree to abide by them. If you do not agree, you must not use our website.</p>

    <h3>2. Use of Services</h3>
    <ul>
        <li>You agree to use our services only for lawful purposes.</li>
        <li>You must not engage in any activity that disrupts or interferes with our website.</li>
        <li>You are responsible for maintaining the confidentiality of your account information.</li>
    </ul>

    <h3>3. Intellectual Property Rights</h3>
    <p>All content on this website, including logos, text, graphics, and software, is the property of Builderstreat and is protected by copyright and intellectual property laws. You may not use or reproduce any material without prior written consent.</p>

    <h3>4. Limitation of Liability</h3>
    <p>We strive to provide accurate information, but we make no guarantees regarding the accuracy or completeness of our content. Builderstreat shall not be liable for any damages arising from the use of our website or services.</p>

    <h3>5. Third-Party Links</h3>
    <p>Our website may contain links to third-party websites. We are not responsible for the content or practices of such websites and encourage you to review their policies.</p>

    <h3>6. Termination of Access</h3>
    <p>We reserve the right to suspend or terminate access to our website at our discretion, without prior notice, for any conduct we believe violates these Terms.</p>

    <h3>7. Changes to Terms</h3>
    <p>We may update these Terms & Conditions from time to time. Any changes will be posted on this page, and continued use of our services will constitute acceptance of those changes.</p>

    <h3>8. Governing Law</h3>
    <p>These Terms & Conditions shall be governed by and construed under the laws of India, without regard to conflict of law principles.</p>

    <h3>9. Contact Us</h3>
    <p>If you have any questions about these Terms & Conditions, please contact us at 
       <a href="mailto:support@builderstreat.com">support@builderstreat.com</a>.</p>
</div>

@include('components.footer')
