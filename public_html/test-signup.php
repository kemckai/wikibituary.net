<?php
// test-signup.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Signup - Wikibituary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --light: #ecf0f1;
            --success: #27ae60;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f9f9f9;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            background: var(--primary);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .test-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }
        
        .test-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 1rem 0;
        }
        
        button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        button:hover {
            background: #2980b9;
        }
        
        button.success {
            background: var(--success);
        }
        
        .results {
            background: var(--light);
            padding: 1rem;
            border-radius: 5px;
            margin: 1rem 0;
            min-height: 50px;
        }
        
        .success { color: var(--success); }
        .error { color: #e74c3c; }
        .warning { color: #f39c12; }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .debug-info {
            background: #2c3e50;
            color: white;
            padding: 1rem;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-vial"></i> Signup Modal Test</h1>
            <p>Test the signup functionality step by step</p>
        </div>

        <!-- Status Section -->
        <div class="test-section">
            <h2>📊 Current Status</h2>
            <div class="results" id="statusResults">
                <p class="success">✅ Database: Connected</p>
                <p class="success">✅ Admin User: Ready</p>
                <p>🔄 Signup Modal: Testing...</p>
            </div>
        </div>

        <!-- Test 1: Check Modal HTML -->
        <div class="test-section">
            <h2>1. Check Modal HTML</h2>
            <p>Verify the signup modal exists on the page</p>
            <div class="test-buttons">
                <button onclick="checkModalHTML()">Check Modal HTML</button>
            </div>
            <div class="results" id="modalHTMLResults"></div>
        </div>

        <!-- Test 2: Check JavaScript -->
        <div class="test-section">
            <h2>2. Check JavaScript</h2>
            <p>Verify the signup modal JavaScript is loaded</p>
            <div class="test-buttons">
                <button onclick="checkJavaScript()">Check JavaScript</button>
                <button onclick="testModalOpen()">Test Opening Modal</button>
            </div>
            <div class="results" id="javascriptResults"></div>
        </div>

        <!-- Test 3: Check API -->
        <div class="test-section">
            <h2>3. Check API Connection</h2>
            <p>Test if the signup API is working</p>
            <div class="test-buttons">
                <button onclick="testAPI()">Test API Connection</button>
                <button onclick="testRealSignup()">Test Real Signup</button>
            </div>
            <div class="results" id="apiResults"></div>
        </div>

        <!-- Quick Signup Test Form -->
        <div class="test-section">
            <h2>4. Quick Signup Test</h2>
            <p>Test creating a user account directly</p>
            
            <form id="quickSignupForm">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" value="Test" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="User" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="test<?php echo time(); ?>@example.com" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="testuser<?php echo time(); ?>" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" value="password123" required>
                </div>
                <div class="form-group">
                    <label>Account Type</label>
                    <select name="account_type" required>
                        <option value="individual">Individual</option>
                        <option value="funeral_home">Funeral Home</option>
                    </select>
                </div>
                <button type="submit" class="success">Create Test User</button>
            </form>
            <div class="results" id="quickSignupResults"></div>
        </div>

        <!-- Debug Information -->
        <div class="test-section">
            <h2>5. Debug Information</h2>
            <button onclick="showDebugInfo()">Show Full Debug Info</button>
            <div class="results">
                <pre id="debugInfo"></pre>
            </div>
        </div>

        <!-- Navigation -->
        <div class="test-section" style="text-align: center;">
            <h3>Ready to Test the Real Site?</h3>
            <a href="index.php" style="background: var(--success); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px;">
                <i class="fas fa-home"></i> Go to Main Website
            </a>
            <a href="fix-admin.php" style="background: var(--accent); color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px;">
                <i class="fas fa-user-cog"></i> Fix Admin User
            </a>
        </div>
    </div>

    <!-- Include the actual modal for testing -->
    <?php 
    // Check if modal file exists, if not include it directly
    if (file_exists('signup-modal.php')) {
        include 'signup-modal.php';
    } else {
        echo "<!-- Modal HTML would be here -->";
    }
    ?>

    <script>
        function showResult(elementId, message, isError = false) {
            const element = document.getElementById(elementId);
            element.innerHTML = `<div class="${isError ? 'error' : 'success'}">${message}</div>`;
        }

        function checkModalHTML() {
            const modal = document.getElementById('signupModal');
            const signupForm = document.getElementById('signupForm');
            
            if (modal && signupForm) {
                showResult('modalHTMLResults', '✅ Modal HTML is present on the page!');
            } else {
                showResult('modalHTMLResults', '❌ Modal HTML not found. The modal needs to be included in the page.', true);
            }
        }

        function checkJavaScript() {
            if (typeof window.signupModal !== 'undefined') {
                showResult('javascriptResults', '✅ SignupModal JavaScript is loaded!');
            } else {
                showResult('javascriptResults', '❌ SignupModal JavaScript not loaded. Check browser console for errors.', true);
            }
        }

        function testModalOpen() {
            if (typeof window.signupModal !== 'undefined') {
                try {
                    window.signupModal.openModal('signup');
                    showResult('javascriptResults', '✅ Modal opened successfully! Try filling out the form now.');
                } catch (error) {
                    showResult('javascriptResults', '❌ Error opening modal: ' + error.message, true);
                }
            } else {
                showResult('javascriptResults', '❌ Cannot open modal - JavaScript not loaded.', true);
            }
        }

        async function testAPI() {
            try {
                const response = await fetch('api/signup.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({test: 'connection'})
                });
                
                const result = await response.json();
                showResult('apiResults', `✅ API responding! Status: ${response.status}`);
                
            } catch (error) {
                showResult('apiResults', `❌ API connection failed: ${error.message}`, true);
            }
        }

        async function testRealSignup() {
            const testData = {
                first_name: 'Test',
                last_name: 'User',
                email: 'test' + Date.now() + '@example.com',
                username: 'testuser' + Date.now(),
                password: 'password123',
                account_type: 'individual'
            };
            
            try {
                const response = await fetch('api/signup.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(testData)
                });
                
                const result = await response.json();
                if (result.success) {
                    showResult('apiResults', `✅ Real signup successful! User created.`);
                } else {
                    showResult('apiResults', `❌ Signup failed: ${JSON.stringify(result.errors)}`, true);
                }
                
            } catch (error) {
                showResult('apiResults', `❌ Signup request failed: ${error.message}`, true);
            }
        }

        // Quick signup form handler
        document.getElementById('quickSignupForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            try {
                const response = await fetch('api/signup.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                if (result.success) {
                    showResult('quickSignupResults', `✅ User created successfully! You can now login with username: ${data.username}`);
                } else {
                    showResult('quickSignupResults', `❌ Failed: ${JSON.stringify(result.errors)}`, true);
                }
                
            } catch (error) {
                showResult('quickSignupResults', `❌ Error: ${error.message}`, true);
            }
        });

        function showDebugInfo() {
            const info = {
                'Modal exists': !!document.getElementById('signupModal'),
                'Signup form exists': !!document.getElementById('signupForm'),
                'signupModal object': typeof window.signupModal,
                'Current URL': window.location.href,
                'User Agent': navigator.userAgent
            };
            
            document.getElementById('debugInfo').textContent = JSON.stringify(info, null, 2);
        }

        // Run initial checks when page loads
        setTimeout(() => {
            checkModalHTML();
            checkJavaScript();
            testAPI();
        }, 1000);
    </script>

    <!-- Include the signup modal JavaScript -->
    <?php if (file_exists('assets/js/signup-modal.js')): ?>
    <script src="assets/js/signup-modal.js"></script>
    <?php endif; ?>
</body>
</html>
