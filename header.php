<?php
// header.php
if (!isset($page_title)) {
    $page_title = "Wikibituary - Celebrating Lives, Preserving Memories";
}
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
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        header {
            background: var(--primary);
            color: white;
            padding: 1rem 0;
            box-shadow: var(--shadow);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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

        .auth-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .auth-buttons button,
        .auth-buttons a {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.3s;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .auth-buttons button:hover,
        .auth-buttons a:hover {
            background: #2980b9;
        }

        .auth-buttons button i,
        .auth-buttons a i {
            font-size: 0.9rem;
        }

        .cta-button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
            font-weight: 500;
        }

        .cta-button:hover {
            background: #2980b9;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }

            nav ul {
                margin: 1rem 0;
            }

            .auth-buttons {
                margin-top: 1rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .auth-buttons button,
            .auth-buttons a {
                padding: 0.4rem 0.8rem;
                font-size: 0.85rem;
                margin: 0.25rem;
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
                    Wikibituary
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="memorials.php">Memorials</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="funeral-homes.php">For Funeral Homes</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="cta-button">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a href="logout.php" class="cta-button" style="background: var(--secondary);">
                            <i class="fas fa-sign-out-alt"></i>
                            Log Out
                        </a>
                    <?php else: ?>
                        <button class="cta-button" data-action="open-login" style="background: transparent; border: 2px solid white;">
                            <i class="fas fa-sign-in-alt"></i>
                            Log In
                        </button>
                        <button class="cta-button" data-action="open-signup">
                            <i class="fas fa-user-plus"></i>
                            Sign Up
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
