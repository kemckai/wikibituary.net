<?php
// accessibility.php
session_start();
$page_title = "Accessibility Statement - Wikibituary";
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
        
        .accessibility-table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .accessibility-table th {
            background: var(--primary);
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
        }
        
        .accessibility-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--light);
        }
        
        .accessibility-table tr:last-child td {
            border-bottom: none;
        }
        
        .status-compliant {
            color: var(--success);
            font-weight: bold;
        }
        
        .status-partial {
            color: #f39c12;
            font-weight: bold;
        }
        
        .status-non-compliant {
            color: var(--error);
            font-weight: bold;
        }
        
        .highlight-box {
            background: #d4edda;
            border-left: 4px solid var(--success);
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 4px;
        }
        
        .info-box {
            background: #d1ecf1;
            border-left: 4px solid var(--accent);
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
            
            .accessibility-table {
                font-size: 0.9rem;
            }
            
            .accessibility-table th,
            .accessibility-table td {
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
                <h1>Accessibility Statement</h1>
                <p class="last-updated">Last Updated: December 1, 2023</p>
            </div>
            
            <div class="legal-section">
                <h2>1. Our Commitment to Accessibility</h2>
                <p>Wikibituary is committed to ensuring digital accessibility for people with disabilities. We are continually improving the user experience for everyone and applying the relevant accessibility standards to make our website accessible to all users.</p>
                
                <div class="highlight-box">
                    <strong>Our Goal:</strong> To provide a website that is accessible to all users, including those with visual, auditory, motor, and cognitive disabilities.
                </div>
            </div>
            
            <div class="legal-section">
                <h2>2. Accessibility Standards</h2>
                <p>We strive to conform to the Web Content Accessibility Guidelines (WCAG) 2.1 Level AA standards. These guidelines help make web content more accessible to people with disabilities and user-friendly for everyone.</p>
                
                <p>Our accessibility efforts include:</p>
                <ul>
                    <li>Following WCAG 2.1 Level AA guidelines</li>
                    <li>Regular accessibility testing and audits</li>
                    <li>User feedback integration</li>
                    <li>Continuous improvement of accessibility features</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>3. Current Accessibility Features</h2>
                
                <table class="accessibility-table">
                    <thead>
                        <tr>
                            <th>Feature</th>
                            <th>Implementation</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Keyboard Navigation</td>
                            <td>All interactive elements accessible via keyboard</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Screen Reader Support</td>
                            <td>Proper heading structure and alt text</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Color Contrast</td>
                            <td>Text meets WCAG AA contrast ratios</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Text Resizing</td>
                            <td>Text can be resized up to 200% without loss of functionality</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Focus Indicators</td>
                            <td>Clear visual focus indicators for keyboard users</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Alternative Text</td>
                            <td>Descriptive alt text for images</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Form Labels</td>
                            <td>All form inputs have associated labels</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Error Messages</td>
                            <td>Clear, descriptive error messages</td>
                            <td class="status-compliant">Compliant</td>
                        </tr>
                        <tr>
                            <td>Video Captions</td>
                            <td>Captions provided for video content</td>
                            <td class="status-partial">Partial</td>
                        </tr>
                        <tr>
                            <td>Audio Descriptions</td>
                            <td>Audio descriptions for video content</td>
                            <td class="status-partial">Partial</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="legal-section">
                <h2>4. Memorial-Specific Accessibility</h2>
                <p>We understand that memorial pages may be accessed by users with various accessibility needs, especially during difficult times. Our memorial features include:</p>
                <ul>
                    <li><strong>High Contrast Mode:</strong> Option for high contrast viewing</li>
                    <li><strong>Large Text Option:</strong> Ability to increase text size for memorial content</li>
                    <li><strong>Audio Memorials:</strong> Text-to-speech functionality for memorial content</li>
                    <li><strong>Simple Navigation:</strong> Clear, simple navigation for memorial pages</li>
                    <li><strong>Keyboard Access:</strong> Full keyboard navigation for memorial interactions</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>5. Assistive Technologies</h2>
                <p>Our website is designed to work with various assistive technologies:</p>
                <ul>
                    <li><strong>Screen Readers:</strong> Compatible with JAWS, NVDA, VoiceOver, and other screen readers</li>
                    <li><strong>Voice Recognition:</strong> Works with Dragon NaturallySpeaking and other voice control software</li>
                    <li><strong>Switch Navigation:</strong> Compatible with switch devices for motor-impaired users</li>
                    <li><strong>Magnification Software:</strong> Works with ZoomText and other magnification tools</li>
                    <li><strong>Keyboard-Only Navigation:</strong> Full functionality without mouse</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>6. Known Limitations</h2>
                <p>While we strive to make our website fully accessible, we acknowledge some current limitations:</p>
                <ul>
                    <li>Some third-party content may not be fully accessible</li>
                    <li>Older memorial content may lack proper accessibility features</li>
                    <li>Some interactive elements may need improvement</li>
                    <li>Video content may not always have captions</li>
                </ul>
                
                <div class="info-box">
                    <strong>Continuous Improvement:</strong> We are actively working to address these limitations and improve accessibility across all areas of our website.
                </div>
            </div>
            
            <div class="legal-section">
                <h2>7. Accessibility Testing</h2>
                <p>We regularly test our website for accessibility using:</p>
                <ul>
                    <li>Automated accessibility testing tools</li>
                    <li>Manual testing with assistive technologies</li>
                    <li>User testing with people with disabilities</li>
                    <li>Expert accessibility audits</li>
                </ul>
                
                <p>Our testing process includes:</p>
                <ul>
                    <li>Regular automated scans using tools like WAVE and axe</li>
                    <li>Manual testing with screen readers</li>
                    <li>Keyboard-only navigation testing</li>
                    <li>Color contrast verification</li>
                    <li>User feedback collection and analysis</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>8. Feedback and Support</h2>
                <p>We welcome feedback on the accessibility of our website. If you encounter any accessibility barriers or have suggestions for improvement, please contact us:</p>
                
                <div class="contact-info">
                    <p><strong>Accessibility Coordinator</strong></p>
                    <p>Email: accessibility@wikibituary.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Memorial Lane, Springfield, IL 62701</p>
                    <p>Response Time: We aim to respond to accessibility feedback within 2 business days</p>
                </div>
            </div>
            
            <div class="legal-section">
                <h2>9. Alternative Access Methods</h2>
                <p>If you experience difficulties accessing our website, we offer alternative methods:</p>
                <ul>
                    <li><strong>Phone Support:</strong> Call us for assistance with memorial creation or management</li>
                    <li><strong>Email Support:</strong> Contact us via email for help with any accessibility issues</li>
                    <li><strong>Assisted Service:</strong> We can help create memorials over the phone</li>
                    <li><strong>Document Formats:</strong> We can provide information in alternative formats upon request</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>10. Future Improvements</h2>
                <p>We are committed to continuous improvement of our accessibility features. Planned improvements include:</p>
                <ul>
                    <li>Enhanced video captioning and audio descriptions</li>
                    <li>Improved mobile accessibility features</li>
                    <li>Additional keyboard shortcuts</li>
                    <li>Enhanced screen reader compatibility</li>
                    <li>User-customizable accessibility settings</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>11. Legal Compliance</h2>
                <p>This accessibility statement is provided in accordance with:</p>
                <ul>
                    <li>Americans with Disabilities Act (ADA)</li>
                    <li>Section 508 of the Rehabilitation Act</li>
                    <li>Web Content Accessibility Guidelines (WCAG) 2.1</li>
                    <li>Other applicable accessibility laws and standards</li>
                </ul>
            </div>
            
            <div class="legal-section">
                <h2>12. Updates to This Statement</h2>
                <p>We will update this accessibility statement as we make improvements to our website's accessibility. The last update date is shown at the top of this page.</p>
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
