<?php
// subscription.php
session_start();
require_once "config/database.php";
require_once "models/Subscription.php";

$database = new Database();
$db = $database->getConnection();
$subscription = new Subscription($db);
$stmt = $subscription->read();

// Check for error messages from session
$error_message = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Plans - Wikibituary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #7f8c8d;
            --accent: #3498db;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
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
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 1.5rem;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        nav ul li a:hover {
            color: var(--accent);
        }
        
        .auth-buttons button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 10px;
            transition: background 0.3s;
        }
        
        .auth-buttons button:hover {
            background: #2980b9;
        }
        
        .page-hero {
            background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(44, 62, 80, 0.9)), 
                        url('https://images.unsplash.com/photo-1511895426328-dc8714191300?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 3rem 0;
            text-align: center;
        }
        
        .page-hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .subscription {
            padding: 4rem 0;
            background-color: white;
        }
        
        .subscription h2 {
            text-align: center;
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 2.2rem;
        }
        
        .subscription > .container > p {
            text-align: center;
            color: var(--secondary);
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }
        
        .pricing-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .pricing-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }
        
        .pricing-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .pricing-card:nth-child(2) {
            border-color: var(--accent);
            transform: scale(1.05);
        }
        
        .pricing-card:nth-child(2)::before {
            content: "Most Popular";
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        
        .pricing-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .price {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 1rem;
        }
        
        .pricing-features {
            list-style: none;
            margin: 2rem 0;
            text-align: left;
        }
        
        .pricing-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
            padding-left: 1.5rem;
        }
        
        .pricing-features li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--success);
            font-weight: bold;
        }
        
        .cta-button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
            font-weight: bold;
        }
        
        .cta-button:hover {
            background: #2980b9;
        }
        
        .cta-button:disabled {
            background: var(--secondary);
            cursor: not-allowed;
        }
        
        footer {
            background: var(--dark);
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }
        
        .footer-column {
            flex: 1;
            min-width: 200px;
            margin-bottom: 1.5rem;
        }
        
        .footer-column h3 {
            margin-bottom: 1rem;
            color: var(--accent);
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer-column ul li a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: var(--accent);
        }
        
        .copyright {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }
        
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin: 1rem 0;
            }
            
            .page-hero h1 {
                font-size: 2rem;
            }
            
            .pricing-cards {
                grid-template-columns: 1fr;
            }
            
            .pricing-card:nth-child(2) {
                transform: none;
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
                    <a href="index.html" style="color: white; text-decoration: none;">Wikibituary</a>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="memorials.html">Memorials</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="subscription.php" style="color: var(--accent);">Subscription Plans</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="window.location.href='dashboard.php'">Dashboard</button>
                        <button onclick="window.location.href='logout.php'">Logout</button>
                    <?php else: ?>
                        <button onclick="window.location.href='login.php'">Log In</button>
                        <button onclick="window.location.href='signup.php'">Sign Up</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <section class="page-hero">
        <div class="container">
            <h1>Subscription Plans</h1>
            <p>Choose the perfect plan for your funeral home to provide families with beautiful, lasting memorials.</p>
        </div>
    </section>

    <section class="subscription">
        <div class="container">
            <h2>Subscription Plans for Funeral Homes</h2>
            <p>Choose the plan that works best for your funeral home to provide families with beautiful, lasting memorials.</p>
            
            <?php if ($error_message): ?>
                <div class="error-message" style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 2rem; border: 1px solid #f5c6cb; text-align: center;">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            <div class="pricing-cards">
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="pricing-card">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <div class="price">$<?php echo number_format($row['price_monthly'], 2); ?>/month</div>
                    <?php if ($row['price_yearly']): ?>
                    <div style="color: var(--success); font-weight: bold; margin-bottom: 1rem;">
                        Save $<?php echo number_format(($row['price_monthly'] * 12) - $row['price_yearly'], 2); ?> with yearly billing!
                    </div>
                    <?php endif; ?>
                    <ul class="pricing-features">
                        <?php 
                        $features = json_decode($row['features'], true);
                        if (is_array($features)) {
                            foreach ($features as $feature): 
                        ?>
                        <li><?php echo htmlspecialchars($feature); ?></li>
                        <?php 
                            endforeach;
                        }
                        ?>
                        <li>Up to <?php echo $row['max_memorials'] == 0 ? 'Unlimited' : $row['max_memorials']; ?> memorials</li>
                    </ul>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button class="cta-button" onclick="selectPlan(<?php echo $row['id']; ?>)">Select Plan</button>
                    <?php else: ?>
                        <button class="cta-button" onclick="window.location.href='signup.php?plan=<?php echo $row['id']; ?>'">Select Plan</button>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Wikibituary</h3>
                    <p>Preserving life stories for future generations through beautiful digital memorials.</p>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="memorials.html">Recent Memorials</a></li>
                        <li><a href="subscription.php">Subscription Plans</a></li>
                        <li><a href="contact.html">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support & Legal</h3>
                    <ul>
                        <li><a href="contact.html">Help Center</a></li>
                        <li><a href="contact.html">Contact Us</a></li>
                        <li><a href="mailto:privacy@wikibituary.com">Privacy Policy</a></li>
                        <li><a href="mailto:legal@wikibituary.com">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Connect</h3>
                    <ul>
                        <li><a href="https://facebook.com/wikibituary" target="_blank"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="https://twitter.com/wikibituary" target="_blank"><i class="fab fa-twitter"></i> Twitter</a></li>
                        <li><a href="https://instagram.com/wikibituary" target="_blank"><i class="fab fa-instagram"></i> Instagram</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Wikibituary LLC. All rights reserved. | Preserving memories for future generations.</p>
                <p style="margin-top: 0.5rem; font-size: 0.8rem;">
                    Licensed Funeral Service Provider | EIN: 12-3456789 | State License: IL-FH-2023-001
                </p>
            </div>
        </div>
    </footer>

    <script>
        function selectPlan(planId) {
            const button = event.target;
            const originalText = button.textContent;
            
            // Show loading state
            button.textContent = 'Processing...';
            button.classList.add('loading');
            button.disabled = true;
            
            // In a real implementation, this would integrate with Stripe
            fetch('process_subscription.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    plan_id: planId,
                    user_id: <?php echo $_SESSION['user_id'] ?? 'null'; ?>
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    if(data.checkout_url) {
                        window.location.href = data.checkout_url;
                    } else {
                        alert('Subscription updated successfully!');
                        window.location.reload();
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            })
            .finally(() => {
                // Reset button state
                button.textContent = originalText;
                button.classList.remove('loading');
                button.disabled = false;
            });
        }
    </script>
</body>
</html>
