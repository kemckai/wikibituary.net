<?php
// dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Dashboard - Wikibituary";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        .dashboard-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .welcome-message {
            text-align: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="dashboard-container">
            <div class="welcome-message">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
                <p>You have successfully logged in to your Wikibituary account.</p>
            </div>
            
            <div class="dashboard-content">
                <h2>Your Account Details</h2>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                <p><strong>Account Type:</strong> <?php echo htmlspecialchars($_SESSION['account_type']); ?></p>
                
                <div style="margin-top: 2rem;">
                    <a href="logout.php" class="cta-button">Log Out</a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>