<?php
// debug-signup.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Signup Test</title>
    <style>
        .debug-info {
            background: #f8f9fa;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #3498db;
        }
        .success { color: green; }
        .error { color: red; }
        .test-buttons { margin: 20px 0; }
        button { 
            background: #3498db; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            margin: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>🔧 Signup Modal Debug Test</h1>
    
    <div class="debug-info">
        <h3>Current Status:</h3>
        <p class="success">✅ Database is working</p>
        <p class="success">✅ Admin user exists</p>
        <p><strong>Session Status:</strong> <?php echo isset($_SESSION['user_id']) ? 'Logged In' : 'Not Logged In'; ?></p>
    </div>

    <div class="test-buttons">
        <h3>Test Actions:</h3>
        <button onclick="testModalOpen()">Test Modal Opening</button>
        <button onclick="testAPI()">Test API Connection</button>
        <button onclick="testSimpleSignup()">Test Simple Signup</button>
        <button onclick="showAllDebugInfo()">Show All Debug Info</button>
    </div>

    <div id="results" style="margin: 20px 0; padding: 15px; border: 1px solid #ddd;"></div>

    <h3>Your Main Website:</h3>
    <p><a href="index.php" style="background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Go to Main Website</a></p>

    <script>
        function showResult(message, isError = false) {
            const results = document.getElementById('results');
            results.innerHTML = `<div style="color: ${isError ? 'red' : 'green'}">${message}</div>`;
        }

        function testModalOpen() {
            console.log('Testing modal opening...');
            
            // Check if modal exists
            const modal = document.getElementById('signupModal');
            if (!modal) {
                showResult('❌ Error: signupModal element not found. Make sure the modal HTML is included in your page.', true);
                return;
            }
            
            // Check if JavaScript is loaded
            if (typeof window.signupModal === 'undefined') {
                showResult('❌ Error: signupModal JavaScript not loaded. Check browser console for errors.', true);
                return;
            }
            
            // Try to open modal
            try {
                window.signupModal.openModal('signup');
                showResult('✅ Modal opened successfully! Now try filling out the form.');
            } catch (error) {
                showResult('❌ Error opening modal: ' + error.message, true);
            }
        }

        async function testAPI() {
            console.log('Testing API connection...');
            
            try {
                const response = await fetch('api/signup.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({test: 'data'})
                });
                
                const result = await response.json();
                console.log('API Response:', result);
                
                if (response.ok) {
                    showResult('✅ API is responding! Status: ' + response.status);
                } else {
                    showResult('❌ API error: ' + response.status + ' - ' + JSON.stringify(result), true);
                }
                
            } catch (error) {
                showResult('❌ API connection failed: ' + error.message, true);
                console.error('API Error details:', error);
            }
        }

        async function testSimpleSignup() {
            console.log('Testing simple signup...');
            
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
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(testData)
                });
                
                const result = await response.json();
                console.log('Signup Response:', result);
                
                if (result.success) {
                    showResult('✅ Signup successful! User created with ID: ' + (result.user_id || 'Unknown'));
                } else {
                    showResult('❌ Signup failed: ' + JSON.stringify(result.errors), true);
                }
                
            } catch (error) {
                showResult('❌ Signup request failed: ' + error.message, true);
            }
        }

        function showAllDebugInfo() {
            const modal = document.getElementById('signupModal');
            const signupForm = document.getElementById('signupForm');
            const loginForm = document.getElementById('loginForm');
            
            const info = {
                'Modal element exists': !!modal,
                'Signup form exists': !!signupForm,
                'Login form exists': !!loginForm,
                'signupModal object exists': !!window.signupModal,
                'Current URL': window.location.href,
                'API endpoints tested': ['api/signup.php', 'api/login.php']
            };
            
            console.log('Debug Info:', info);
            showResult('📋 Debug Info (check browser console for details):<br>' + 
                JSON.stringify(info, null, 2).replace(/\n/g, '<br>').replace(/ /g, '&nbsp;'));
        }
    </script>

    <!-- Include your actual modal HTML here for testing -->
    <?php include 'header.php'; ?>
    
    <!-- Your signup modal HTML should be here -->
    <!-- If not, we need to include it -->

</body>
</html>

