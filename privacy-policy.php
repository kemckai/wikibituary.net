<?php
// privacy-policy.php
session_start();
$page_title = "Privacy Policy - Wikibituary";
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
        
        .legal-section {
            margin-bottom: 2rem;
        }
        
        .legal-section h2 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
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
                <h1>Privacy Policy</h1>
                <p class="last-updated">Last Updated: December 1, 2023</p>
            </div>
            
            <div class="legal-section">
                <h2>1. Introduction</h2>
                <p>Wikibituary ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our memorial platform services.</p>
                <p>Please read this Privacy Policy carefully. By accessing or using our services, you agree to the collection and use of information in accordance with this policy.</p>
            </div>
            
            <div class="legal-section">
                <h2>2. Information We Collect</h2>
                
                <h3>Personal Information</h3>
                <p>We may collect personal information that you voluntarily provide to us, including:</p>
                <ul>
                    <li><strong>Account Information:</strong> Name, email address, phone number, funeral home details</li>
                    <li><strong>Payment Information:</strong> Billing address, payment card details (processed securely by our payment processors)</li>
                    <li><strong>Memorial Content:</strong> Photos, biographies, dates, family information, and other content you upload</li>
                    <li><strong>Communications:</strong> Messages, comments, and other communications</li>
                </ul>
                
                <h3>Automatically Collected Information</h3>
                <p>When you use our services, we may automatically collect:</p>
                <ul>
                    <li><strong>Usage Data:</strong> IP address, browser type, device information, pages visited, time spent</li>
                    <li><strong>Cookies and Tracking:</strong> We use cookies and similar technologies to enhance your experience</li>
                    <li><strong>Location Data:</strong> General location information based on IP address</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>3. How We Use Your Information</h2>
                <p>We use the collected information for various purposes:</p>
                <ul>
                    <li>To provide and maintain our memorial services</li>
                    <li>To process your subscriptions and payments</li>
                    <li>To create and display memorial pages as requested</li>
                    <li>To communicate with you about our services</li>
                    <li>To provide customer support</li>
                    <li>To improve and personalize our services</li>
                    <li>To ensure the security of our platform</li>
                    <li>To comply with legal obligations</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>4. Memorial Data and Privacy</h2>
                <p>Memorial pages may contain sensitive personal information. We treat this data with the utmost respect and confidentiality:</p>
                <ul>
                    <li>Memorial creators control the visibility of each memorial page</li>
                    <li>By default, memorials are publicly accessible unless set to private</li>
                    <li>We preserve memorial data for historical purposes as outlined in our Terms</li>
                    <li>Family members can request modifications to memorial content</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>5. Data Sharing and Disclosure</h2>
                <p>We do not sell your personal information. We may share information in these circumstances:</p>
                <ul>
                    <li><strong>Service Providers:</strong> With trusted third parties who assist us in operating our platform (payment processors, hosting providers)</li>
                    <li><strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                    <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
                    <li><strong>With Your Consent:</strong> When you explicitly authorize us to share information</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>6. Data Security</h2>
                <p>We implement appropriate security measures to protect your information:</p>
                <ul>
                    <li>Encryption of sensitive data in transit and at rest</li>
                    <li>Regular security assessments and monitoring</li>
                    <li>Access controls and authentication measures</li>
                    <li>Secure data backup procedures</li>
                </ul>
                <p>However, no method of electronic transmission or storage is 100% secure, and we cannot guarantee absolute security.</p>
            </div>
            
            <div class="legal-section">
                <h2>7. Data Retention</h2>
                <p>We retain your information for as long as necessary to fulfill the purposes outlined in this policy:</p>
                <ul>
                    <li><strong>Account Data:</strong> Retained while your account is active and for a reasonable period thereafter</li>
                    <li><strong>Memorial Data:</strong> Preserved indefinitely for historical and archival purposes</li>
                    <li><strong>Payment Data:</strong> Retained as required by financial regulations</li>
                    <li><strong>Analytics Data:</strong> Retained in aggregated and anonymized form</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>8. Your Rights and Choices</h2>
                <p>Depending on your location, you may have the following rights:</p>
                <ul>
                    <li><strong>Access:</strong> Request copies of your personal information</li>
                    <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                    <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                    <li><strong>Restriction:</strong> Request limitation of how we use your information</li>
                    <li><strong>Portability:</strong> Request transfer of your data to another service</li>
                    <li><strong>Objection:</strong> Object to certain processing activities</li>
                </ul>
                <p>To exercise these rights, please contact us using the information below.</p>
            </div>
            
            <div class="legal-section">
                <h2>9. International Data Transfers</h2>
                <p>Your information may be transferred to and processed in countries other than your own. We ensure appropriate safeguards are in place for such transfers in compliance with applicable data protection laws.</p>
            </div>
            
            <div class="legal-section">
                <h2>10. Children's Privacy</h2>
                <p>Our services are not directed to individuals under 16. We do not knowingly collect personal information from children under 16. If you become aware that a child has provided us with personal information, please contact us.</p>
            </div>
            
            <div class="legal-section">
                <h2>11. Changes to This Privacy Policy</h2>
                <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date. Continued use of our services after changes constitutes acceptance of the updated policy.</p>
            </div>
            
            <div class="legal-section">
                <h2>12. Contact Us</h2>
                <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                <div class="contact-info">
                    <p><strong>Wikibituary Data Protection Officer</strong></p>
                    <p>Email: privacy@wikibituary.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Memorial Lane, Springfield, IL 62701</p>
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
