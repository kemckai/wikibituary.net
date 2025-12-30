<?php
// file-checker.php
echo "<h2>📁 File Checker - What Actually Exists</h2>";
echo "<p><strong>Current directory:</strong> " . getcwd() . "</p>";
echo "<p><strong>Script directory:</strong> " . __DIR__ . "</p>";

// Change to script directory
chdir(__DIR__);

$files_to_check = [
    'signup-modal.php' => 'Main modal file (root)',
    'includes/signup-modal.php' => 'Includes folder modal file', 
    'assets/js/signup-modal.js' => 'JavaScript file',
    'api/signup.php' => 'Signup API',
    'config/database.php' => 'Database config',
    'index.php' => 'Main homepage',
    'simple-test.php' => 'Simple test page',
    'test-modal.html' => 'Full modal test'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>File Path</th><th>Description</th><th>Status</th><th>Size</th></tr>";

foreach ($files_to_check as $file => $description) {
    if (file_exists($file)) {
        $size = filesize($file);
        $size_formatted = number_format($size) . ' bytes';
        echo "<tr>";
        echo "<td><code>$file</code></td>";
        echo "<td>$description</td>";
        echo "<td style='color: green; font-weight: bold;'>✅ EXISTS</td>";
        echo "<td>$size_formatted</td>";
        echo "</tr>";
    } else {
        echo "<tr>";
        echo "<td><code>$file</code></td>";
        echo "<td>$description</td>";
        echo "<td style='color: red; font-weight: bold;'>❌ MISSING</td>";
        echo "<td>-</td>";
        echo "</tr>";
    }
}

echo "</table>";

echo "<hr>";
echo "<h3>📋 Quick Actions:</h3>";
echo "<ul>";
echo "<li><a href='simple-test.php'>Test Simple Modal</a> - Basic modal test</li>";
echo "<li><a href='test-modal.html'>Test Full Modal</a> - Complete modal with styling</li>";
echo "<li><a href='index.php'>Main Website</a> - Your homepage</li>";
echo "<li><a href='check-files.php'>Detailed Check</a> - More comprehensive check</li>";
echo "</ul>";

echo "<hr>";
echo "<h3>🔍 What This Tells Us:</h3>";

$includes_modal = file_exists('includes/signup-modal.php');
$root_modal = file_exists('signup-modal.php');
$js_file = file_exists('assets/js/signup-modal.js');

if ($includes_modal && $js_file) {
    echo "<p style='color: green; background: #d4edda; padding: 10px; border-radius: 5px;'>";
    echo "✅ <strong>GOOD NEWS!</strong> Both the modal HTML and JavaScript files exist in the correct locations.";
    echo "</p>";
    echo "<p>The modal should work. If it's not opening, check:</p>";
    echo "<ul>";
    echo "<li>Browser console for JavaScript errors (F12)</li>";
    echo "<li>That index.php includes the modal file</li>";
    echo "<li>That the JavaScript file is loaded</li>";
    echo "</ul>";
} else {
    echo "<p style='color: orange; background: #fff3cd; padding: 10px; border-radius: 5px;'>";
    echo "⚠️ <strong>MISSING FILES DETECTED</strong>";
    echo "</p>";
    
    if (!$includes_modal) {
        echo "<p style='color: red;'>❌ Modal HTML is missing from includes/ folder</p>";
    }
    if (!$js_file) {
        echo "<p style='color: red;'>❌ JavaScript file is missing from assets/js/ folder</p>";
    }
}

// Check if index.php includes the modal
if (file_exists('index.php')) {
    $index_content = file_get_contents('index.php');
    
    echo "<hr>";
    echo "<h3>🔎 Checking index.php Integration:</h3>";
    
    if (strpos($index_content, 'includes/signup-modal.php') !== false) {
        echo "<p style='color: green;'>✅ index.php includes the modal HTML</p>";
    } else if (strpos($index_content, 'signup-modal.php') !== false) {
        echo "<p style='color: orange;'>⚠️ index.php includes modal but path might be wrong</p>";
    } else {
        echo "<p style='color: red;'>❌ index.php does NOT include the modal HTML</p>";
    }
    
    if (strpos($index_content, 'assets/js/signup-modal.js') !== false) {
        echo "<p style='color: green;'>✅ index.php loads the JavaScript file</p>";
    } else {
        echo "<p style='color: red;'>❌ index.php does NOT load the JavaScript file</p>";
    }
}
?>

