{{-- resources/views/privacy-policy.blade.php --}}

@include('components.header')

<style>
    .privacy-container {
        max-width: 100%;
        margin-top: 80px;
        padding: 40px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.7;
        color: #333;
    }

    .privacy-container h1 {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        color: #6E7E1D;
        margin-bottom: 30px;
        border-bottom: 2px solid #eee;
        padding-bottom: 15px;
    }

    .privacy-container h3 {
        font-size: 1.3rem;
        margin-top: 25px;
        margin-bottom: 10px;
        color: #6E7E1D;
        font-weight: 600;
    }

    .privacy-container p, 
    .privacy-container ul {
        font-size: 1rem;
        color: #555;
    }

    .privacy-container ul {
        padding-left: 20px;
    }

    .privacy-container ul li {
        margin-bottom: 8px;
    }

    .privacy-container a {
        color: #6E7E1D;
        text-decoration: none;
        font-weight: 500;
    }

    .privacy-container a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .privacy-container {
            padding: 20px;
        }
        .privacy-container h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="privacy-container">
    <h1>Privacy Policy</h1>
    <p>At <strong>Builderstreat</strong>, we value your privacy and are committed to protecting your personal information. 
       This Privacy Policy outlines how we collect, use, and safeguard the information you provide to us.</p>

    <h3>1. Information We Collect</h3>
    <p>We may collect personal information such as your name, email address, phone number, and usage details 
       when you interact with our website or services.</p>

    <h3>2. How We Use Your Information</h3>
    <ul>
        <li>To provide and improve our services</li>
        <li>To respond to inquiries and support requests</li>
        <li>To send important updates and notifications</li>
        <li>To comply with legal obligations</li>
    </ul>

    <h3>3. Data Protection</h3>
    <p>We implement security measures to protect your data against unauthorized access, alteration, disclosure, or destruction.</p>

    <h3>4. Sharing of Information</h3>
    <p>We do not sell or trade your personal information. However, we may share information with trusted third-party service providers who assist us in operating our website and services.</p>

    <h3>5. Cookies</h3>
    <p>Our website may use cookies to enhance your browsing experience. You may choose to disable cookies through your browser settings.</p>

    <h3>6. Your Rights</h3>
    <p>You have the right to access, update, or request deletion of your personal information. 
       To exercise these rights, please contact us at <a href="mailto:support@builderstreat.com">support@builderstreat.com</a>.</p>

    <h3>7. Changes to this Policy</h3>
    <p>We may update this Privacy Policy from time to time. Updates will be posted on this page with the revised date.</p>

    <h3>8. Contact Us</h3>
    <p>If you have any questions regarding this Privacy Policy, please contact us at 
       <a href="mailto:support@builderstreat.com">support@builderstreat.com</a>.</p>
</div>

@include('components.footer')
