<?php
// simple-test.php - All-in-one test
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .test-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        button:hover {
            background: #2980b9;
        }
        .modal { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.5); 
            z-index: 1000;
        }
        .modal-content { 
            background: white; 
            margin: 100px auto; 
            padding: 30px; 
            width: 400px; 
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .success { color: #27ae60; }
        .error { color: #e74c3c; }
    </style>
</head>
<body>
    <div class="test-box">
        <h1>🧪 Simple Modal Test</h1>
        <p>This is a basic test to verify modal functionality works.</p>
        
        <button onclick="openModal()">Click Me - Open Modal</button>
        <button onclick="testConsole()">Test Console Logging</button>
        
        <div id="results" style="margin-top: 20px;"></div>
    </div>

    <div class="test-box">
        <h2>📋 Status Checks</h2>
        <div id="status">
            <p class="success">✅ HTML loaded</p>
            <p class="success">✅ CSS working</p>
            <p id="jsStatus">🔄 Checking JavaScript...</p>
        </div>
    </div>
    
    <div id="myModal" class="modal">
        <div class="modal-content">
            <h2>🎉 It Works!</h2>
            <p>The modal is working perfectly!</p>
            <p>This means your basic setup is correct.</p>
            <button onclick="closeModal()">Close Modal</button>
        </div>
    </div>

    <div class="test-box">
        <h3>🔗 Navigation</h3>
        <a href="index.php">← Back to main site</a> | 
        <a href="test-modal.html">Test full modal</a> | 
        <a href="check-files.php">Check files</a>
    </div>

    <script>
        console.log('✅ Simple test page loaded!');
        
        // Update JS status
        document.getElementById('jsStatus').innerHTML = '<p class="success">✅ JavaScript working</p>';
        
        function openModal() {
            console.log('Opening modal...');
            document.getElementById('myModal').style.display = 'block';
            document.getElementById('results').innerHTML = '<p class="success">✅ Modal opened!</p>';
        }
        
        function closeModal() {
            console.log('Closing modal...');
            document.getElementById('myModal').style.display = 'none';
            document.getElementById('results').innerHTML = '<p class="success">✅ Modal closed!</p>';
        }
        
        function testConsole() {
            console.log('🧪 Console test - This message should appear in browser console');
            console.log('Current time:', new Date().toLocaleTimeString());
            console.log('Page URL:', window.location.href);
            document.getElementById('results').innerHTML = '<p class="success">✅ Check browser console (F12) for messages!</p>';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('myModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>

