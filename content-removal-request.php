<?php
// content-removal-request.php
session_start();
$page_title = "Content Removal Request - Wikibituary";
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
        
        .form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light);
        }
        
        .form-header h1 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .form-group label.required::after {
            content: " *";
            color: var(--error);
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .submit-button {
            background: var(--primary);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 4px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }
        
        .submit-button:hover {
            background: var(--dark);
        }
        
        .submit-button:disabled {
            background: var(--secondary);
            cursor: not-allowed;
        }
        
        .info-box {
            background: #d1ecf1;
            border-left: 4px solid var(--accent);
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 4px;
        }
        
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 4px;
        }
        
        .success-message {
            background: #d4edda;
            border-left: 4px solid var(--success);
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 4px;
            display: none;
        }
        
        .error-message {
            background: #f8d7da;
            border-left: 4px solid var(--error);
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 4px;
            display: none;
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
            .form-container {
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
            
            .form-row {
                grid-template-columns: 1fr;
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
        <div class="form-container">
            <div class="form-header">
                <h1>Content Removal Request</h1>
                <p>Submit a request to remove content from Wikibituary</p>
            </div>
            
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <strong>Request Submitted Successfully!</strong>
                <p>Your content removal request has been submitted. We will review it and respond within 2-3 business days.</p>
            </div>
            
            <div class="error-message" id="errorMessage">
                <i class="fas fa-exclamation-circle"></i>
                <strong>Error:</strong>
                <p id="errorText"></p>
            </div>
            
            <form id="removalRequestForm">
                <div class="form-section">
                    <h3>Request Information</h3>
                    
                    <div class="form-group">
                        <label for="request_type" class="required">Type of Request</label>
                        <select id="request_type" name="request_type" required>
                            <option value="">Select request type</option>
                            <option value="copyright">Copyright Infringement</option>
                            <option value="privacy">Privacy Violation</option>
                            <option value="defamation">Defamation</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="memorial_id">Related Memorial (if applicable)</label>
                        <input type="text" id="memorial_id" name="memorial_id" placeholder="Enter memorial ID or URL">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Requester Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="requester_name" class="required">Your Name</label>
                            <input type="text" id="requester_name" name="requester_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="requester_email" class="required">Email Address</label>
                            <input type="email" id="requester_email" name="requester_email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="requester_relationship">Your Relationship to the Content</label>
                        <input type="text" id="requester_relationship" name="requester_relationship" 
                               placeholder="e.g., Family member, Copyright owner, etc.">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Content Details</h3>
                    
                    <div class="form-group">
                        <label for="content_description" class="required">Description of Content to Remove</label>
                        <textarea id="content_description" name="content_description" required
                                  placeholder="Please provide a detailed description of the content you want removed, including specific text, images, or other materials."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="reason" class="required">Reason for Removal</label>
                        <textarea id="reason" name="reason" required
                                  placeholder="Please explain why this content should be removed. Include any relevant legal basis or concerns."></textarea>
                    </div>
                </div>
                
                <div class="info-box">
                    <h4><i class="fas fa-info-circle"></i> Important Information</h4>
                    <ul>
                        <li>We will review your request within 2-3 business days</li>
                        <li>We may contact you for additional information</li>
                        <li>False or malicious requests may result in legal action</li>
                        <li>For copyright claims, please refer to our <a href="dmca.php">DMCA Policy</a></li>
                    </ul>
                </div>
                
                <div class="warning-box">
                    <h4><i class="fas fa-exclamation-triangle"></i> Legal Notice</h4>
                    <p>By submitting this request, you confirm that the information provided is accurate and that you have a good faith belief that the content violates applicable laws or policies. Making false claims may result in liability for damages.</p>
                </div>
                
                <button type="submit" class="submit-button" id="submitButton">
                    <i class="fas fa-paper-plane"></i> Submit Request
                </button>
            </form>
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
    
    <script>
        document.getElementById('removalRequestForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitButton = document.getElementById('submitButton');
            const successMessage = document.getElementById('successMessage');
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            
            // Disable submit button
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            
            // Hide previous messages
            successMessage.style.display = 'none';
            errorMessage.style.display = 'none';
            
            // Collect form data
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('api/legal.php?action=submit_removal_request', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    successMessage.style.display = 'block';
                    this.reset();
                } else {
                    errorText.textContent = result.message || 'An error occurred';
                    errorMessage.style.display = 'block';
                }
            } catch (error) {
                errorText.textContent = 'Network error. Please try again.';
                errorMessage.style.display = 'block';
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Request';
            }
        });
    </script>
</body>
</html>
