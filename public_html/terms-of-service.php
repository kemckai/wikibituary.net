<?php
// terms-of-service.php
session_start();
$page_title = "Terms of Service - Wikibituary";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #7f8c8d;
            --accent: #3498db;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
            --error: #e74c3c;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .logo a {
            color: white;
            text-decoration: none;
        }
        
        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        nav a:hover {
            color: var(--accent);
        }
        
        .legal-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .legal-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light);
        }
        
        .legal-header h1 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .last-updated {
            color: var(--secondary);
            font-style: italic;
        }
        
        .toc-nav {
            background: var(--light);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .toc-nav h3 {
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .toc-nav ul {
            list-style: none;
            padding: 0;
            columns: 2;
            column-gap: 2rem;
        }
        
        .toc-nav li {
            margin-bottom: 0.5rem;
            break-inside: avoid;
        }
        
        .toc-nav a {
            color: var(--accent);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .toc-nav a:hover {
            text-decoration: underline;
            color: var(--primary);
        }
        
        .legal-section {
            margin-bottom: 2rem;
        }
        
        .legal-section h2 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid var(--light);
        }
        
        .legal-section h3 {
            color: var(--dark);
            margin: 1.5rem 0 0.5rem 0;
            font-size: 1.2rem;
        }
        
        .legal-section p {
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .legal-section ul {
            margin: 1rem 0;
            padding-left: 2rem;
        }
        
        .legal-section li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        
        .highlight-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 4px;
        }
        
        .definition-list {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        
        .definition-list dt {
            font-weight: bold;
            margin-top: 1rem;
            color: var(--primary);
        }
        
        .definition-list dd {
            margin-left: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .contact-info {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
        }
        
        footer {
            background-color: var(--primary);
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-column h3 {
            margin-bottom: 1rem;
            color: var(--accent);
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column li {
            margin-bottom: 0.5rem;
        }
        
        .footer-column a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column a:hover {
            color: var(--accent);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--light);
        }
        
        @media (max-width: 768px) {
            .legal-container {
                margin: 1rem;
                padding: 1rem;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin: 1rem 0;
            }
            
            .toc-nav ul {
                columns: 1;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-book-open"></i>
                    <a href="index.html">Wikibituary</a>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="memorials.html">Memorials</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="funeral-homes.html">For Funeral Homes</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="legal-container">
            <div class="legal-header">
                <h1>Terms of Service</h1>
                <p class="last-updated">Last Updated: December 1, 2023</p>
            </div>
            
            <div class="toc-nav">
                <h3>Table of Contents</h3>
                <ul>
                    <li><a href="#acceptance">1. Acceptance of Terms</a></li>
                    <li><a href="#definitions">2. Definitions</a></li>
                    <li><a href="#accounts">3. Accounts and Registration</a></li>
                    <li><a href="#services">4. Services Description</a></li>
                    <li><a href="#subscriptions">5. Subscriptions and Payments</a></li>
                    <li><a href="#content">6. User Content and Memorials</a></li>
                    <li><a href="#conduct">7. User Conduct</a></li>
                    <li><a href="#intellectual">8. Intellectual Property</a></li>
                    <li><a href="#privacy">9. Privacy and Data Protection</a></li>
                    <li><a href="#termination">10. Termination</a></li>
                    <li><a href="#disclaimers">11. Disclaimers</a></li>
                    <li><a href="#limitation">12. Limitation of Liability</a></li>
                    <li><a href="#indemnification">13. Indemnification</a></li>
                    <li><a href="#disputes">14. Dispute Resolution</a></li>
                    <li><a href="#changes">15. Changes to Terms</a></li>
                    <li><a href="#contact">16. Contact Information</a></li>
                </ul>
            </div>
            
            <div class="legal-section" id="acceptance">
                <h2>1. Acceptance of Terms</h2>
                <p>By accessing or using Wikibituary's website, applications, or services (collectively, the "Services"), you agree to be bound by these Terms of Service and our Privacy Policy. If you disagree with any part of these terms, you may not access our Services.</p>
                
                <div class="highlight-box">
                    <strong>Important:</strong> These terms contain a mandatory arbitration provision and class action waiver. Please read Section 14 carefully.
                </div>
            </div>
            
            <div class="legal-section" id="definitions">
                <h2>2. Definitions</h2>
                <div class="definition-list">
                    <dl>
                        <dt>"Services"</dt>
                        <dd>Wikibituary's memorial creation and hosting platform, including all features, websites, and applications.</dd>
                        
                        <dt>"Memorial"</dt>
                        <dd>A digital tribute page created to honor and remember a deceased individual.</dd>
                        
                        <dt>"Creator"</dt>
                        <dd>The individual or funeral home that creates and manages a Memorial.</dd>
                        
                        <dt>"User"</dt>
                        <dd>Any person who accesses or uses our Services.</dd>
                        
                        <dt>"Content"</dt>
                        <dd>Any text, images, videos, audio, or other materials uploaded to our Services.</dd>
                        
                        <dt>"Subscription"</dt>
                        <dd>A paid plan that provides access to premium features and memorial creation capabilities.</dd>
                    </dl>
                </div>
            </div>
            
            <div class="legal-section" id="accounts">
                <h2>3. Accounts and Registration</h2>
                
                <h3>3.1 Account Creation</h3>
                <p>To access certain features, you must register for an account. You agree to:</p>
                <ul>
                    <li>Provide accurate, current, and complete information</li>
                    <li>Maintain and promptly update your account information</li>
                    <li>Maintain the security of your password</li>
                    <li>Accept responsibility for all activities under your account</li>
                    <li>Notify us immediately of any unauthorized use</li>
                </ul>
                
                <h3>3.2 Account Types</h3>
                <p>We offer two types of accounts:</p>
                <ul>
                    <li><strong>Individual Accounts:</strong> For personal memorial creation and viewing</li>
                    <li><strong>Funeral Home Accounts:</strong> For professional memorial creation services (requires subscription)</li>
                </ul>
            </div>
            
            <div class="legal-section" id="services">
                <h2>4. Services Description</h2>
                <p>Wikibituary provides a platform for creating and maintaining digital memorials. Our services include:</p>
                <ul>
                    <li>Memorial page creation and customization</li>
                    <li>Photo and video hosting for memorial content</li>
                    <li>Guest book and condolence message features</li>
                    <li>Memorial linking between family members</li>
                    <li>Long-term archival and preservation</li>
                    <li>Subscription-based features for funeral homes</li>
                </ul>
                
                <div class="highlight-box">
                    <strong>Historical Preservation:</strong> Memorials become part of our historical archive after 100 years and may be made publicly available for historical and genealogical research purposes.
                </div>
            </div>
            
            <div class="legal-section" id="subscriptions">
                <h2>5. Subscriptions and Payments</h2>
                
                <h3>5.1 Subscription Plans</h3>
                <p>We offer various subscription plans for funeral homes, as detailed on our pricing page. All prices are in U.S. dollars.</p>
                
                <h3>5.2 Billing and Renewal</h3>
                <ul>
                    <li>Subscriptions automatically renew at the end of each billing cycle</li>
                    <li>You may cancel automatic renewal at any time</li>
                    <li>We use third-party payment processors; you agree to their terms</li>
                    <li>All fees are non-refundable except as required by law</li>
                </ul>
                
                <h3>5.3 Free Trial</h3>
                <p>We may offer free trials at our discretion. You may be required to cancel before the trial ends to avoid charges.</p>
            </div>
            
            <div class="legal-section" id="content">
                <h2>6. User Content and Memorials</h2>
                
                <h3>6.1 Content Ownership</h3>
                <p>You retain ownership of any content you submit to our Services. By submitting content, you grant us a worldwide, non-exclusive, royalty-free license to use, display, and distribute that content in connection with our Services.</p>
                
                <h3>6.2 Content Guidelines</h3>
                <p>You agree not to upload content that:</p>
                <ul>
                    <li>Infringes on any third-party rights</li>
                    <li>Is illegal, obscene, defamatory, or threatening</li>
                    <li>Contains personal information without consent</li>
                    <li>Impersonates any person or entity</li>
                    <li>Contains viruses or malicious code</li>
                </ul>
                
                <h3>6.3 Memorial Moderation</h3>
                <p>We reserve the right to remove or modify any memorial that violates these terms or that we deem inappropriate.</p>
                
                <h3>6.4 Memorial Transfer</h3>
                <p>Upon verified request from immediate family members, memorial management may be transferred to another account.</p>
            </div>
            
            <div class="legal-section" id="conduct">
                <h2>7. User Conduct</h2>
                <p>You agree not to:</p>
                <ul>
                    <li>Use our Services for any illegal purpose</li>
                    <li>Harass, abuse, or harm others</li>
                    <li>Interfere with or disrupt our Services</li>
                    <li>Attempt to gain unauthorized access to our systems</li>
                    <li>Use automated systems to access our Services</li>
                    <li>Circumvent any access or use restrictions</li>
                </ul>
            </div>
            
            <div class="legal-section" id="intellectual">
                <h2>8. Intellectual Property</h2>
                <p>The Wikibituary platform, including all source code, databases, functionality, software, website designs, and text, are our property and protected by copyright and trademark laws.</p>
                
                <p>You may not:</p>
                <ul>
                    <li>Copy, modify, or create derivative works</li>
                    <li>Reverse engineer or attempt to extract source code</li>
                    <li>Use our name, logos, or trademarks without permission</li>
                    <li>Remove any copyright or proprietary notices</li>
                </ul>
            </div>
            
            <div class="legal-section" id="privacy">
                <h2>9. Privacy and Data Protection</h2>
                <p>Your privacy is important to us. Our <a href="privacy-policy.php">Privacy Policy</a> explains how we collect, use, and protect your information. By using our Services, you consent to our collection and use of information as described in the Privacy Policy.</p>
            </div>
            
            <div class="legal-section" id="termination">
                <h2>10. Termination</h2>
                <p>We may terminate or suspend your account and access to our Services at our sole discretion, without notice, for conduct that we believe violates these Terms or is harmful to other users, us, or third parties.</p>
                
                <p>Upon termination:</p>
                <ul>
                    <li>Your right to use our Services will immediately cease</li>
                    <li>Active subscriptions will be canceled</li>
                    <li>Memorial content may be preserved as required by our archival policies</li>
                </ul>
            </div>
            
            <div class="legal-section" id="disclaimers">
                <h2>11. Disclaimers</h2>
                <p>OUR SERVICES ARE PROVIDED "AS IS" AND "AS AVAILABLE" WITHOUT WARRANTIES OF ANY KIND, EITHER EXPRESS OR IMPLIED. WE DISCLAIM ALL WARRANTIES, INCLUDING BUT NOT LIMITED TO IMPLIED WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, AND NON-INFRINGEMENT.</p>
                
                <p>We do not warrant that:</p>
                <ul>
                    <li>Our Services will be uninterrupted or error-free</li>
                    <li>Defects will be corrected</li>
                    <li>Our Services are free of viruses or other harmful components</li>
                    <li>The results of using our Services will meet your requirements</li>
                </ul>
            </div>
            
            <div class="legal-section" id="limitation">
                <h2>12. Limitation of Liability</h2>
                <p>TO THE FULLEST EXTENT PERMITTED BY LAW, IN NO EVENT SHALL WIKIBITUARY, ITS DIRECTORS, EMPLOYEES, OR AGENTS BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES, INCLUDING WITHOUT LIMITATION, LOSS OF PROFITS, DATA, USE, GOODWILL, OR OTHER INTANGIBLE LOSSES, RESULTING FROM:</p>
                <ul>
                    <li>YOUR ACCESS TO OR USE OF OR INABILITY TO ACCESS OR USE THE SERVICES</li>
                    <li>ANY CONDUCT OR CONTENT OF ANY THIRD PARTY ON THE SERVICES</li>
                    <li>ANY CONTENT OBTAINED FROM THE SERVICES</li>
                    <li>UNAUTHORIZED ACCESS, USE, OR ALTERATION OF YOUR TRANSMISSIONS OR CONTENT</li>
                </ul>
            </div>
            
            <div class="legal-section" id="indemnification">
                <h2>13. Indemnification</h2>
                <p>You agree to defend, indemnify, and hold harmless Wikibituary and its licensees and licensors from and against any claims, damages, obligations, losses, liabilities, costs, or debt arising from:</p>
                <ul>
                    <li>Your use of and access to our Services</li>
                    <li>Your violation of these Terms</li>
                    <li>Your violation of any third-party right</li>
                    <li>Any content you submit to our Services</li>
                </ul>
            </div>
            
            <div class="legal-section" id="disputes">
                <h2>14. Dispute Resolution</h2>
                
                <h3>14.1 Binding Arbitration</h3>
                <p>Any dispute arising from these Terms or your use of our Services shall be resolved through binding arbitration in accordance with the American Arbitration Association's rules.</p>
                
                <h3>14.2 Class Action Waiver</h3>
                <p>You agree to resolve disputes on an individual basis and waive any right to participate in class actions or class-wide arbitration.</p>
                
                <h3>14.3 Governing Law</h3>
                <p>These Terms shall be governed by the laws of the State of Illinois, without regard to its conflict of law provisions.</p>
            </div>
            
            <div class="legal-section" id="changes">
                <h2>15. Changes to Terms</h2>
                <p>We reserve the right to modify these Terms at any time. We will provide notice of material changes via email or through our Services. Continued use after changes constitutes acceptance of the modified Terms.</p>
            </div>
            
            <div class="legal-section" id="contact">
                <h2>16. Contact Information</h2>
                <div class="contact-info">
                    <p><strong>Wikibituary</strong></p>
                    <p>Email: legal@wikibituary.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Memorial Lane, Springfield, IL 62701</p>
                    <p>For copyright-related inquiries: copyright@wikibituary.com</p>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About Wikibituary</h3>
                    <p>Preserving memories and celebrating lives through beautiful, lasting digital memorials.</p>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="memorials.html">Recent Memorials</a></li>
                        <li><a href="funeral-homes.html">Create a Memorial</a></li>
                        <li><a href="funeral-homes.html">For Funeral Homes</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="contact.html">Help Center</a></li>
                        <li><a href="contact.html">Contact Us</a></li>
                        <li><a href="content-removal-request.php">Content Removal Request</a></li>
                        <li><a href="mailto:legal@wikibituary.com">GDPR Compliance</a></li>
                        <li><a href="mailto:legal@wikibituary.com">Data Retention Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Legal</h3>
                    <ul>
                        <li><a href="privacy-policy.php">Privacy Policy</a></li>
                        <li><a href="terms-of-service.php">Terms of Service</a></li>
                        <li><a href="cookie-policy.php">Cookie Policy</a></li>
                        <li><a href="dmca.php">DMCA Policy</a></li>
                        <li><a href="accessibility.php">Accessibility Statement</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Information</h3>
                    <p><i class="fas fa-envelope"></i> support@wikibituary.com</p>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                    <p><i class="fas fa-map-marker-alt"></i> Springfield, IL</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 Wikibituary. All rights reserved. | Licensed Funeral Service Provider | EIN: 12-3456789 | State License: IL-FH-2023-001</p>
            </div>
        </div>
    </footer>
</body>
</html>
