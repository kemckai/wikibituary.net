<?php
// check-files.php
echo "<h2>🔍 Checking Required Files</h2>";

$required_files = [
    'includes/signup-modal.php' => 'Modal HTML structure',
    'assets/js/signup-modal.js' => 'Modal JavaScript',
    'api/signup.php' => 'Signup API endpoint',
    'api/login.php' => 'Login API endpoint',
    'config/database.php' => 'Database configuration',
    'models/User.php' => 'User model',
    'index.php' => 'Main homepage',
    'dashboard.php' => 'User dashboard',
    'test-modal.html' => 'Modal test page'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>File</th><th>Description</th><th>Status</th></tr>";

foreach ($required_files as $file => $description) {
    $exists = file_exists($file);
    $status = $exists ? "✅ EXISTS" : "❌ MISSING";
    $color = $exists ? "green" : "red";
    
    echo "<tr>";
    echo "<td><code>$file</code></td>";
    echo "<td>$description</td>";
    echo "<td style='color: $color; font-weight: bold;'>$status</td>";
    echo "</tr>";
}

echo "</table>";

// Check if modal is included in index.php
echo "<h3>📄 Checking index.php for modal inclusion</h3>";
if (file_exists('index.php')) {
    $index_content = file_get_contents('index.php');
    
    if (strpos($index_content, 'signupModal') !== false) {
        echo "<p style='color: green;'>✅ index.php contains modal HTML (signupModal)</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ index.php does NOT contain inline modal HTML</p>";
    }
    
    if (strpos($index_content, 'signup-modal.js') !== false) {
        echo "<p style='color: green;'>✅ index.php includes signup-modal.js</p>";
    } else {
        echo "<p style='color: red;'>❌ index.php does NOT include signup-modal.js</p>";
    }
} else {
    echo "<p style='color: red;'>❌ index.php not found</p>";
}

// Check JavaScript file content
echo "<h3>📜 Checking JavaScript File</h3>";
if (file_exists('assets/js/signup-modal.js')) {
    $js_content = file_get_contents('assets/js/signup-modal.js');
    $has_class = strpos($js_content, 'class SignupModal') !== false;
    $has_init = strpos($js_content, 'window.signupModal') !== false;
    
    if ($has_class) {
        echo "<p style='color: green;'>✅ SignupModal class found</p>";
    } else {
        echo "<p style='color: red;'>❌ SignupModal class NOT found</p>";
    }
    
    if ($has_init) {
        echo "<p style='color: green;'>✅ window.signupModal initialization found</p>";
    } else {
        echo "<p style='color: red;'>❌ window.signupModal initialization NOT found</p>";
    }
    
    $size = filesize('assets/js/signup-modal.js');
    echo "<p>File size: " . number_format($size) . " bytes</p>";
} else {
    echo "<p style='color: red;'>❌ signup-modal.js not found</p>";
}

// Check modal HTML file
echo "<h3>📋 Checking Modal HTML File</h3>";
if (file_exists('includes/signup-modal.php')) {
    $modal_content = file_get_contents('includes/signup-modal.php');
    $has_signup_form = strpos($modal_content, 'id="signupForm"') !== false;
    $has_login_form = strpos($modal_content, 'id="loginForm"') !== false;
    
    if ($has_signup_form) {
        echo "<p style='color: green;'>✅ Signup form found in modal</p>";
    } else {
        echo "<p style='color: red;'>❌ Signup form NOT found</p>";
    }
    
    if ($has_login_form) {
        echo "<p style='color: green;'>✅ Login form found in modal</p>";
    } else {
        echo "<p style='color: red;'>❌ Login form NOT found</p>";
    }
    
    $size = filesize('includes/signup-modal.php');
    echo "<p>File size: " . number_format($size) . " bytes</p>";
} else {
    echo "<p style='color: red;'>❌ includes/signup-modal.php not found</p>";
}

// Recommendations
echo "<h3>💡 Recommendations</h3>";
echo "<ul>";
echo "<li>✅ Use <code>test-modal.html</code> for testing (has all CSS built-in)</li>";
echo "<li>✅ Upload all files to Hostinger for full functionality</li>";
echo "<li>✅ Database connection only works on Hostinger server</li>";
echo "<li>✅ Modal will work locally but API calls need Hostinger</li>";
echo "</ul>";

echo "<h3>🔗 Quick Links</h3>";
echo "<p><a href='test-modal.html'>Test Modal (Standalone)</a></p>";
echo "<p><a href='test-signup.php'>Test Signup (Full)</a></p>";
echo "<p><a href='index.php'>Main Website</a></p>";
?>

