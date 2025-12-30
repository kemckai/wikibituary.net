<?php
// dmca.php
session_start();
$page_title = "DMCA Policy - Wikibituary";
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
        
        .highlight-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 4px;
        }
        
        .warning-box {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 4px;
        }
        
        .contact-info {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        
        .form-section h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .form-section ul {
            margin: 1rem 0;
            padding-left: 2rem;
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
                <h1>DMCA Policy</h1>
                <p class="last-updated">Last Updated: December 1, 2023</p>
            </div>
            
            <div class="legal-section">
                <h2>1. Digital Millennium Copyright Act (DMCA) Compliance</h2>
                <p>Wikibituary respects the intellectual property rights of others and expects our users to do the same. We comply with the Digital Millennium Copyright Act (DMCA) and will respond to valid copyright infringement notices.</p>
                <p>This policy outlines the procedures for reporting copyright infringement and our response process.</p>
            </div>
            
            <div class="legal-section">
                <h2>2. Reporting Copyright Infringement</h2>
                <p>If you believe that your copyrighted work has been copied and is accessible on our website in a way that constitutes copyright infringement, you may notify us by providing the following information:</p>
                
                <div class="form-section">
                    <h3>Required Information for DMCA Notice</h3>
                    <ul>
                        <li><strong>Identification:</strong> A description of the copyrighted work that you claim has been infringed</li>
                        <li><strong>Location:</strong> The specific URL or location where the allegedly infringing material is located</li>
                        <li><strong>Contact Information:</strong> Your name, address, telephone number, and email address</li>
                        <li><strong>Good Faith Statement:</strong> A statement that you have a good faith belief that the use of the material is not authorized by the copyright owner, its agent, or the law</li>
                        <li><strong>Accuracy Statement:</strong> A statement that the information in the notification is accurate and that you are authorized to act on behalf of the copyright owner</li>
                        <li><strong>Signature:</strong> Your physical or electronic signature</li>
                    </ul>
                </div>
            </div>
            
            <div class="legal-section">
                <h2>3. Memorial Content Considerations</h2>
                <p>Given the sensitive nature of memorial content, we have special considerations for DMCA notices involving memorial pages:</p>
                <ul>
                    <li>Memorial content often includes family photos and personal materials</li>
                    <li>We require additional verification for memorial-related claims</li>
                    <li>Family members may have legitimate rights to memorial content</li>
                    <li>We may contact memorial creators before taking action</li>
                </ul>
                
                <div class="highlight-box">
                    <strong>Important:</strong> If you are reporting content on a memorial page, please specify your relationship to the deceased individual and provide additional context about your rights to the material.
                </div>
            </div>
            
            <div class="legal-section">
                <h2>4. How to Submit a DMCA Notice</h2>
                <p>Please send your DMCA notice to our designated copyright agent:</p>
                
                <div class="contact-info">
                    <p><strong>Wikibituary Copyright Agent</strong></p>
                    <p>Email: copyright@wikibituary.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Memorial Lane, Springfield, IL 62701</p>
                    <p>Subject Line: "DMCA Copyright Infringement Notice"</p>
                </div>
                
                <div class="warning-box">
                    <strong>Warning:</strong> Making a false claim of copyright infringement may result in liability for damages, including costs and attorney's fees. Please ensure you have a good faith belief that the material infringes your copyright before submitting a notice.
                </div>
            </div>
            
            <div class="legal-section">
                <h2>5. Our Response Process</h2>
                <p>Upon receiving a valid DMCA notice, we will:</p>
                <ul>
                    <li>Review the notice for completeness and validity</li>
                    <li>For memorial content, contact the memorial creator for additional context</li>
                    <li>Remove or disable access to the allegedly infringing material</li>
                    <li>Notify the user who posted the material</li>
                    <li>Provide the user with a copy of the DMCA notice</li>
                    <li>Inform the user of their right to submit a counter-notice</li>
                </ul>
                
                <p>We typically respond to valid DMCA notices within 24-48 hours during business days.</p>
            </div>
            
            <div class="legal-section">
                <h2>6. Counter-Notification Process</h2>
                <p>If you believe your content was removed in error, you may submit a counter-notification. Your counter-notification must include:</p>
                <ul>
                    <li>Identification of the material that was removed</li>
                    <li>A statement under penalty of perjury that you have a good faith belief the material was removed by mistake</li>
                    <li>Your name, address, and telephone number</li>
                    <li>A statement consenting to the jurisdiction of the federal court in your district</li>
                    <li>Your physical or electronic signature</li>
                </ul>
                
                <div class="highlight-box">
                    <strong>Note:</strong> If you submit a counter-notification, we may restore the material after 10-14 business days unless the original complainant files a court action.
                </div>
            </div>
            
            <div class="legal-section">
                <h2>7. Repeat Infringer Policy</h2>
                <p>In accordance with the DMCA, we maintain a policy of terminating accounts of users who are repeat infringers. A user will be considered a repeat infringer if they have been the subject of multiple valid DMCA notices.</p>
            </div>
            
            <div class="legal-section">
                <h2>8. Fair Use Considerations</h2>
                <p>We recognize that some uses of copyrighted material may constitute fair use under copyright law, including:</p>
                <ul>
                    <li>Educational or research purposes</li>
                    <li>News reporting or commentary</li>
                    <li>Memorial or tribute purposes</li>
                    <li>Historical or genealogical research</li>
                </ul>
                
                <p>If you believe your use constitutes fair use, please include this information in your counter-notification.</p>
            </div>
            
            <div class="legal-section">
                <h2>9. International Copyright</h2>
                <p>While the DMCA is a U.S. law, we respect international copyright laws and will consider valid notices from copyright holders worldwide. However, our response process follows U.S. DMCA procedures.</p>
            </div>
            
            <div class="legal-section">
                <h2>10. Contact Information</h2>
                <p>For questions about this DMCA policy or to submit a notice, please contact:</p>
                <div class="contact-info">
                    <p><strong>Wikibituary Legal Department</strong></p>
                    <p>Email: legal@wikibituary.com</p>
                    <p>Copyright Agent: copyright@wikibituary.com</p>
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
