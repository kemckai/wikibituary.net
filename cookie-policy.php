<?php
// cookie-policy.php
session_start();
$page_title = "Cookie Policy - Wikibituary";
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
        
        .cookie-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .cookie-table th {
            background: var(--primary);
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
        }
        
        .cookie-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--light);
        }
        
        .cookie-table tr:last-child td {
            border-bottom: none;
        }
        
        .cookie-type {
            font-weight: bold;
            color: var(--primary);
        }
        
        .highlight-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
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
            
            .cookie-table {
                font-size: 0.9rem;
            }
            
            .cookie-table th,
            .cookie-table td {
                padding: 0.5rem;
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
                <h1>Cookie Policy</h1>
                <p class="last-updated">Last Updated: December 1, 2023</p>
            </div>
            
            <div class="legal-section">
                <h2>1. What Are Cookies?</h2>
                <p>Cookies are small text files that are placed on your computer or mobile device when you visit our website. They are widely used to make websites work more efficiently and to provide information to website owners.</p>
                <p>Cookies allow us to recognize your device and remember information about your visit, such as your preferred language and other settings. This can make your next visit easier and the site more useful to you.</p>
            </div>
            
            <div class="legal-section">
                <h2>2. How We Use Cookies</h2>
                <p>Wikibituary uses cookies for several purposes:</p>
                <ul>
                    <li><strong>Essential Cookies:</strong> Required for the website to function properly</li>
                    <li><strong>Performance Cookies:</strong> Help us understand how visitors use our website</li>
                    <li><strong>Functionality Cookies:</strong> Remember your preferences and settings</li>
                    <li><strong>Marketing Cookies:</strong> Used to deliver relevant advertisements</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>3. Types of Cookies We Use</h2>
                
                <table class="cookie-table">
                    <thead>
                        <tr>
                            <th>Cookie Type</th>
                            <th>Purpose</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="cookie-type">Session Cookies</td>
                            <td>Maintain your login session and remember your preferences during your visit</td>
                            <td>Until you close your browser</td>
                        </tr>
                        <tr>
                            <td class="cookie-type">Authentication Cookies</td>
                            <td>Keep you logged in to your account securely</td>
                            <td>30 days</td>
                        </tr>
                        <tr>
                            <td class="cookie-type">Analytics Cookies</td>
                            <td>Help us understand how visitors interact with our website (Google Analytics)</td>
                            <td>2 years</td>
                        </tr>
                        <tr>
                            <td class="cookie-type">Preference Cookies</td>
                            <td>Remember your language, theme, and display preferences</td>
                            <td>1 year</td>
                        </tr>
                        <tr>
                            <td class="cookie-type">Security Cookies</td>
                            <td>Protect against fraud and ensure website security</td>
                            <td>1 year</td>
                        </tr>
                        <tr>
                            <td class="cookie-type">Chat Widget Cookies</td>
                            <td>Enable live chat functionality and remember chat sessions</td>
                            <td>7 days</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="legal-section">
                <h2>4. Third-Party Cookies</h2>
                <p>We may also use third-party services that set their own cookies:</p>
                <ul>
                    <li><strong>Google Analytics:</strong> Tracks website usage and performance</li>
                    <li><strong>Payment Processors:</strong> Secure payment processing (Stripe, PayPal)</li>
                    <li><strong>Social Media:</strong> Social sharing buttons and embedded content</li>
                    <li><strong>Live Chat:</strong> Customer support chat functionality</li>
                </ul>
                
                <div class="highlight-box">
                    <strong>Note:</strong> Third-party cookies are subject to their respective privacy policies. We do not control these cookies.
                </div>
            </div>
            
            <div class="legal-section">
                <h2>5. Managing Your Cookie Preferences</h2>
                
                <h3>5.1 Browser Settings</h3>
                <p>You can control and delete cookies through your browser settings. Most browsers allow you to:</p>
                <ul>
                    <li>View what cookies are stored on your device</li>
                    <li>Delete individual cookies or all cookies</li>
                    <li>Block cookies from specific websites</li>
                    <li>Block third-party cookies</li>
                    <li>Clear cookies when you close your browser</li>
                </ul>
                
                <h3>5.2 Browser-Specific Instructions</h3>
                <ul>
                    <li><strong>Chrome:</strong> Settings > Privacy and Security > Cookies and other site data</li>
                    <li><strong>Firefox:</strong> Options > Privacy & Security > Cookies and Site Data</li>
                    <li><strong>Safari:</strong> Preferences > Privacy > Manage Website Data</li>
                    <li><strong>Edge:</strong> Settings > Cookies and site permissions</li>
                </ul>
                
                <h3>5.3 Cookie Consent</h3>
                <p>When you first visit our website, you'll see a cookie consent banner. You can:</p>
                <ul>
                    <li>Accept all cookies</li>
                    <li>Reject non-essential cookies</li>
                    <li>Customize your preferences</li>
                    <li>Change your preferences at any time</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>6. Impact of Disabling Cookies</h2>
                <p>If you choose to disable cookies, some features of our website may not function properly:</p>
                <ul>
                    <li>You may need to log in repeatedly</li>
                    <li>Your preferences may not be saved</li>
                    <li>Some interactive features may not work</li>
                    <li>Live chat may not function properly</li>
                    <li>Payment processing may be affected</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>7. Memorial-Specific Cookie Usage</h2>
                <p>For memorial pages, we use additional cookies to:</p>
                <ul>
                    <li>Remember visitor preferences for memorial viewing</li>
                    <li>Track condolence message submissions</li>
                    <li>Maintain memorial customization settings</li>
                    <li>Preserve memorial sharing preferences</li>
                    <li>Enable memorial guest book functionality</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>8. Updates to This Cookie Policy</h2>
                <p>We may update this Cookie Policy from time to time to reflect changes in our practices or for other operational, legal, or regulatory reasons. We will notify you of any material changes by posting the updated policy on our website.</p>
            </div>
            
            <div class="legal-section">
                <h2>9. Contact Us</h2>
                <p>If you have any questions about our use of cookies, please contact us:</p>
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
