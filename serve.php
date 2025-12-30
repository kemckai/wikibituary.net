<?php
// serve.php - Simple PHP development server
// Run with: php serve.php

$port = 8002;
$host = 'localhost';
$root = __DIR__;

echo "Wikibituary PHP Server starting...\n";
echo "Server running at: http://{$host}:{$port}\n";
echo "Document root: {$root}\n";
echo "Press Ctrl+C to stop the server\n\n";

// Start the built-in PHP server
$command = "php -S {$host}:{$port} -t {$root}";
echo "Command: {$command}\n\n";

// Execute the server
passthru($command);
?>
