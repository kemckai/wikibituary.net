<?php
session_start();
$page_title = "Wikibituary - Celebrating Lives, Preserving Memories";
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
        
        html {
            scroll-behavior: smooth;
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
        
        .hero {
            background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.8)), 
                        url('https://images.unsplash.com/photo-1511895426328-dc8714191300?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 4rem 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
        }
        
        .cta-button {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .cta-button:hover {
            background: #2980b9;
        }
        
        .features {
            padding: 4rem 0;
            background-color: white;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }
        
        .feature-card h3 {
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .how-it-works {
            padding: 4rem 0;
            background-color: var(--light);
        }
        
        .steps {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 2rem;
        }
        
        .step {
            flex: 1;
            min-width: 250px;
            text-align: center;
            padding: 1.5rem;
        }
        
        .step-number {
            background: var(--accent);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .memorial-preview {
            padding: 4rem 0;
            background-color: white;
        }
        
        .memorial-card {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .memorial-header {
            background: var(--primary);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .memorial-name {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }
        
        .memorial-dates {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .memorial-content {
            padding: 2rem;
        }
        
        .memorial-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1.5rem;
            display: block;
            border: 5px solid var(--light);
        }
        
        .memorial-bio {
            margin-bottom: 2rem;
            line-height: 1.8;
        }
        
        .memorial-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .link-button {
            background: var(--light);
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            color: var(--dark);
            transition: background 0.3s;
        }
        
        .link-button:hover {
            background: #dde4e6;
        }
        
        .reactions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .reaction-button {
            background: var(--light);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .reaction-button:hover {
            background: #dde4e6;
        }
        
        .comments-section {
            margin-top: 2rem;
        }
        
        .comment {
            background: var(--light);
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .comment-author {
            font-weight: bold;
        }
        
        .comment-date {
            color: var(--secondary);
            font-size: 0.9rem;
        }
        
        .subscription {
            padding: 4rem 0;
            background: var(--primary);
            color: white;
            text-align: center;
        }
        
        .subscription h2 {
            margin-bottom: 1rem;
        }
        
        .subscription p {
            max-width: 600px;
            margin: 0 auto 2rem;
        }
        
        .pricing-cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .pricing-card {
            background: white;
            color: var(--dark);
            border-radius: 8px;
            padding: 2rem;
            width: 300px;
            box-shadow: var(--shadow);
        }
        
        .pricing-card h3 {
            margin-bottom: 1rem;
            color: var(--primary);
        }
        
        .price {
            font-size: 2rem;
            font-weight: bold;
            margin: 1rem 0;
            color: var(--accent);
        }
        
        .pricing-features {
            list-style: none;
            margin-bottom: 2rem;
            text-align: left;
        }
        
        .pricing-features li {
            margin-bottom: 0.5rem;
            padding-left: 1.5rem;
            position: relative;
        }
        
        .pricing-features li:before {
            content: "✓";
            color: var(--success);
            position: absolute;
            left: 0;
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
        
        /* Business Forms */
        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        .form-group textarea {
            height: 120px;
            resize: vertical;
        }
        
        .submit-btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #2980b9;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 2% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .modal-body {
            padding: 2rem;
            overflow-y: auto;
            flex: 1;
            max-height: calc(90vh - 120px);
            scrollbar-width: thin;
            scrollbar-color: var(--accent) transparent;
        }
        
        .modal-body::-webkit-scrollbar {
            width: 6px;
        }
        
        .modal-body::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .modal-body::-webkit-scrollbar-thumb {
            background-color: var(--accent);
            border-radius: 3px;
        }
        
        .modal-body::-webkit-scrollbar-thumb:hover {
            background-color: #2980b9;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 1.5rem 2rem;
            position: relative;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .close-modal {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 1.5rem;
            color: white;
            background: none;
            border: none;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }

        .close-modal:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-tabs {
            display: flex;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--light);
        }

        .modal-tab {
            flex: 1;
            padding: 0.75rem 1rem;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            color: var(--secondary);
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }

        .modal-tab.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
        }

        .modal-tab:hover {
            color: var(--primary);
            background-color: var(--light);
        }

        .modal-form {
            display: none;
        }

        .modal-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-group input.error {
            border-color: #e74c3c;
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-row .form-group {
            flex: 1;
        }

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }

        .strength-bar {
            height: 4px;
            background-color: #ecf0f1;
            border-radius: 2px;
            margin-top: 0.25rem;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .strength-weak { background-color: #e74c3c; width: 33%; }
        .strength-medium { background-color: #f39c12; width: 66%; }
        .strength-strong { background-color: #27ae60; width: 100%; }

        .form-footer {
            margin-top: 1.5rem;
            text-align: center;
        }

        .submit-btn {
            width: 100%;
            padding: 0.875rem 2rem;
            background: linear-gradient(135deg, var(--accent), #2980b9);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .submit-btn:disabled {
            background: var(--secondary);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .form-switch {
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .form-switch a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .form-switch a:hover {
            text-decoration: underline;
        }

        .social-login {
            margin: 1.5rem 0;
            text-align: center;
        }

        .social-divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .social-divider::before,
        .social-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: #e1e8ed;
        }

        .social-divider span {
            padding: 0 1rem;
        }

        .social-buttons {
            display: flex;
            gap: 1rem;
        }

        .social-btn {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-weight: 600;
        }

        .social-btn.google:hover {
            border-color: #db4437;
            background-color: #fff5f5;
        }

        .social-btn.facebook:hover {
            border-color: #4267B2;
            background-color: #f5f7ff;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            display: none;
        }

        .success-message.show {
            display: block;
        }

        /* Loading state */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .modal-content {
                margin: 1% auto;
                width: 98%;
                max-height: 95vh;
            }
            
            .modal-header {
                padding: 1rem 1.25rem;
            }
            
            .modal-body {
                padding: 1.25rem;
                max-height: calc(95vh - 100px);
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .social-buttons {
                flex-direction: column;
            }
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: var(--primary);
        }
        
        .success-message {
            background: var(--success);
            color: white;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            display: none;
        }
        
        .error-message {
            background: #e74c3c;
            color: white;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            display: none;
        }
        
        .business-info {
            background: var(--light);
            padding: 2rem;
            border-radius: 8px;
            margin: 2rem 0;
        }
        
        .business-info h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .business-info p {
            margin-bottom: 0.5rem;
        }
        
        .business-info strong {
            color: var(--primary);
        }
        
        /* Live Chat Widget */
        .live-chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .chat-button {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 20px;
            cursor: pointer;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .chat-button:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .chat-button.offline {
            background: var(--secondary);
        }

        .chat-container {
            position: absolute;
            bottom: 70px;
            right: 0;
            width: 350px;
            height: 500px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-container.active {
            display: flex;
        }

        .chat-header {
            background: var(--primary);
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--success);
        }

        .status-dot.offline {
            background: var(--secondary);
        }

        .chat-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .chat-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .message {
            max-width: 80%;
            padding: 10px 15px;
            border-radius: 18px;
            margin-bottom: 5px;
            position: relative;
        }

        .message.user {
            background: var(--accent);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }

        .message.agent {
            background: var(--light);
            color: var(--dark);
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        .message.system {
            background: #fff3cd;
            color: #856404;
            align-self: center;
            font-size: 0.8rem;
            max-width: 90%;
            text-align: center;
        }

        .message-time {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 5px;
        }

        .chat-input-area {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }

        .chat-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }

        .chat-input:focus {
            border-color: var(--accent);
        }

        .send-button {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-welcome {
            text-align: center;
            padding: 20px;
            color: var(--secondary);
        }

        .agent-typing {
            padding: 10px 15px;
            font-style: italic;
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .business-hours {
            font-size: 0.8rem;
            opacity: 0.8;
            margin-top: 5px;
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
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .steps {
                flex-direction: column;
            }
            
            .step {
                margin-bottom: 2rem;
            }

            .chat-container {
                width: 100vw;
                height: 100vh;
                bottom: 0;
                right: 0;
                border-radius: 0;
            }
            
            .live-chat-widget {
                bottom: 10px;
                right: 10px;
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
                        <li><a href="index.php" style="color: var(--accent);">Home</a></li>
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

    <section id="home" class="hero">
        <div class="container">
            <h1>Celebrating Lives, Preserving Memories</h1>
            <p>Wikibituary is a respectful platform where families can create beautiful memorial pages, share stories, and connect memories that will be preserved for generations to come.</p>
            <button class="cta-button" data-action="open-signup">
                <i class="fas fa-plus-circle"></i>
                Create a Memorial
            </button>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2 class="section-title">How Wikibituary Works</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3>Create a Life Page</h3>
                    <p>Funeral homes with subscriptions can create beautiful memorial pages with photos, stories, and links to celebrate a life.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Share Memories</h3>
                    <p>Family and friends can contribute stories, photos, and condolences, creating a rich tapestry of memories.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-link"></i>
                    </div>
                    <h3>Connect Lives</h3>
                    <p>Link memorials to friends and family members who have passed, showing how lives were interconnected.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Preserve for Posterity</h3>
                    <p>After 100 years, memorials become part of the public historical record, preserving legacies for future generations.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">Simple Process for Funeral Homes</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Subscribe</h3>
                    <p>Funeral homes choose a subscription plan that fits their needs.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Create</h3>
                    <p>Set up beautiful memorial pages for clients with photos and stories.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Invite</h3>
                    <p>Share the memorial with family and friends to contribute memories.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Preserve</h3>
                    <p>The memorial becomes a permanent part of our historical archive.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="features">
        <div class="container">
            <h2 class="section-title">About Wikibituary</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>We believe every life deserves to be remembered and celebrated. Wikibituary provides a respectful, beautiful platform for preserving life stories and connecting memories across generations.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Privacy & Respect</h3>
                    <p>We understand the sensitive nature of memorial content. All memorials are private by default, with families controlling who can view and contribute to their loved one's page.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Historical Archive</h3>
                    <p>After 100 years, memorials become part of our public historical archive, ensuring that life stories are preserved for future generations to learn from and appreciate.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Partnership</h3>
                    <p>We work closely with funeral homes to provide families with professional memorial services that honor their loved ones with dignity and care.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="memorials" class="memorial-preview">
        <div class="container">
            <h2 class="section-title">Sample Memorial Page</h2>
            <div class="memorial-card">
                <div class="memorial-header">
                    <h2 class="memorial-name">Eleanor Margaret Johnson</h2>
                    <div class="memorial-dates">April 12, 1935 - September 8, 2023</div>
                </div>
                <div class="memorial-content">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=688&q=80" alt="Eleanor Johnson" class="memorial-image">
                    <div class="memorial-bio">
                        <p>Eleanor Margaret Johnson lived a life full of love, laughter, and purpose. Born in Springfield, she dedicated 35 years to teaching elementary school children, touching countless young lives with her patience and wisdom.</p>
                        <p>An avid gardener, Eleanor cultivated a beautiful rose garden that was the envy of her neighborhood. She was also a talented painter, with several of her landscapes displayed in local galleries. Eleanor believed in community service, volunteering at the local food bank well into her retirement.</p>
                        <p>She is survived by her three children, seven grandchildren, and two great-grandchildren who will continue to cherish her memory and the values she instilled in them.</p>
                    </div>
                    <div class="memorial-links">
                        <a href="#memorials" class="link-button">Family Photos</a>
                        <a href="#memorials" class="link-button">Favorite Recipes</a>
                        <a href="#memorials" class="link-button">Gardening Blog</a>
                        <a href="#memorials" class="link-button">Linked Memorial: Robert Johnson (Husband)</a>
                    </div>
                    <div class="reactions">
                        <button class="reaction-button"><i class="fas fa-heart"></i> 142</button>
                        <button class="reaction-button"><i class="fas fa-pray"></i> 89</button>
                        <button class="reaction-button"><i class="fas fa-sad-tear"></i> 203</button>
                    </div>
                    <div class="comments-section">
                        <h3>Memories & Condolences</h3>
                        <div class="comment">
                            <div class="comment-header">
                                <span class="comment-author">Sarah Mitchell</span>
                                <span class="comment-date">September 10, 2023</span>
                            </div>
                            <p>Mrs. Johnson was my third grade teacher and she instilled in me a love of reading that has lasted my entire life. I'll always remember how she made each student feel special and capable.</p>
                        </div>
                        <div class="comment">
                            <div class="comment-header">
                                <span class="comment-author">Michael Thompson</span>
                                <span class="comment-date">September 9, 2023</span>
                            </div>
                            <p>Eleanor was the heart of our neighborhood. Her beautiful garden was a testament to her caring nature. She will be deeply missed by all who knew her.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="funeral-homes" class="subscription">
        <div class="container">
            <h2>Subscription Plans for Funeral Homes</h2>
            <p>Choose the plan that works best for your funeral home to provide families with beautiful, lasting memorials.</p>
            <div class="pricing-cards">
                <div class="pricing-card">
                    <h3>Basic</h3>
                    <div class="price">$49/month</div>
                    <ul class="pricing-features">
                        <li>Up to 10 memorials</li>
                        <li>Basic customization</li>
                        <li>Photo galleries</li>
                        <li>Standard support</li>
                    </ul>
                    <button class="cta-button" onclick="openSubscriptionModal('basic')">Select Plan</button>
                </div>
                <div class="pricing-card">
                    <h3>Professional</h3>
                    <div class="price">$99/month</div>
                    <ul class="pricing-features">
                        <li>Up to 25 memorials</li>
                        <li>Advanced customization</li>
                        <li>Video tributes</li>
                        <li>Priority support</li>
                        <li>Memorial linking</li>
                    </ul>
                    <button class="cta-button" onclick="openSubscriptionModal('professional')">Select Plan</button>
                </div>
                <div class="pricing-card">
                    <h3>Enterprise</h3>
                    <div class="price">$199/month</div>
                    <ul class="pricing-features">
                        <li>Unlimited memorials</li>
                        <li>Full customization</li>
                        <li>Video & audio tributes</li>
                        <li>24/7 premium support</li>
                        <li>Advanced analytics</li>
                        <li>White-label options</li>
                    </ul>
                    <button class="cta-button" onclick="openSubscriptionModal('enterprise')">Select Plan</button>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="how-it-works">
        <div class="container">
            <h2 class="section-title">Contact Wikibituary</h2>
            
            <div class="business-info">
                <h3>Business Information</h3>
                <p><strong>Company:</strong> Wikibituary LLC</p>
                <p><strong>Address:</strong> 123 Memorial Drive, Suite 100, Springfield, IL 62701</p>
                <p><strong>Phone:</strong> 1-800-WIKIBITUARY (1-800-945-4248)</p>
                <p><strong>Email:</strong> info@wikibituary.com</p>
                <p><strong>Business Hours:</strong> Monday-Friday 9:00 AM - 6:00 PM EST</p>
                <p><strong>Emergency Support:</strong> Available 24/7 for active subscribers</p>
            </div>
            
            <div class="contact-form">
                <h3>Get Started Today</h3>
                <form id="contactForm">
                    <div class="success-message" id="contactSuccessMessage">
                        Thank you! We'll contact you within 24 hours to discuss your memorial needs.
                    </div>
                    <div class="error-message" id="contactErrorMessage">
                        Please fill in all required fields.
                    </div>
                    
                    <div class="form-group">
                        <label for="contactName">Full Name *</label>
                        <input type="text" id="contactName" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactEmail">Email Address *</label>
                        <input type="email" id="contactEmail" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactPhone">Phone Number</label>
                        <input type="tel" id="contactPhone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="contactCompany">Funeral Home/Organization</label>
                        <input type="text" id="contactCompany" name="company">
                    </div>
                    
                    <div class="form-group">
                        <label for="contactInquiry">Type of Inquiry *</label>
                        <select id="contactInquiry" name="inquiry" required>
                            <option value="">Select an option</option>
                            <option value="subscription">Funeral Home Subscription</option>
                            <option value="memorial">Create a Memorial</option>
                            <option value="support">Technical Support</option>
                            <option value="partnership">Partnership Opportunity</option>
                            <option value="general">General Question</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactMessage">Message *</label>
                        <textarea id="contactMessage" name="message" placeholder="Tell us about your needs..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
            
            <div class="steps">
                <div class="step">
                    <div class="step-number">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Support</h3>
                    <p>support@wikibituary.com<br>We respond within 24 hours</p>
                </div>
                <div class="step">
                    <div class="step-number">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Phone Support</h3>
                    <p>1-800-WIKIBITUARY<br>Mon-Fri 9AM-6PM EST</p>
                </div>
                <div class="step">
                    <div class="step-number">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Live Chat</h3>
                    <p>Available on our website<br>Instant support during business hours</p>
                </div>
                <div class="step">
                    <div class="step-number">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>Funeral Home Sales</h3>
                    <p>sales@wikibituary.com<br>Dedicated account managers</p>
                </div>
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
                        <li><a href="index.php">Home</a></li>
                        <li><a href="memorials.php">Recent Memorials</a></li>
                        <li><a href="#" data-action="open-signup">Create a Memorial</a></li>
                        <li><a href="funeral-homes.php">For Funeral Homes</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="contact.php">Help Center</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="content-removal-request.php">Content Removal Request</a></li>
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

    <!-- Live Chat Widget -->
    <div class="live-chat-widget">
        <button class="chat-button" id="chatToggle">
            <i class="fas fa-comments"></i>
            <span id="chatButtonText">Live Chat</span>
        </button>
        
        <div class="chat-container" id="chatContainer">
            <div class="chat-header">
                <div class="chat-status">
                    <div class="status-dot" id="statusDot"></div>
                    <span id="statusText">Connecting...</span>
                </div>
                <button class="chat-close" id="chatClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="chat-messages" id="chatMessages">
                <div class="chat-welcome">
                    <h4>Welcome to Wikibituary Support</h4>
                    <p>How can we help you today?</p>
                    <div class="business-hours" id="businessHours">
                        <i class="fas fa-clock"></i>
                        Available Mon-Fri, 9AM-6PM EST
                    </div>
                </div>
            </div>
            
            <div class="chat-input-area">
                <input type="text" class="chat-input" id="chatInput" placeholder="Type your message..." disabled>
                <button class="send-button" id="sendButton" disabled>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Subscription Modal -->
    <div id="subscriptionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-crown"></i> Start Your Subscription</h2>
                <button class="close-modal" onclick="closeModal('subscriptionModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="success-message" id="subscriptionSuccess">
                    <i class="fas fa-check-circle"></i>
                    Thank you! Your subscription request has been submitted. We'll contact you within 24 hours to complete setup.
                </div>
                <div class="error-message" id="subscriptionError">
                    <i class="fas fa-exclamation-circle"></i>
                    Please fill in all required fields.
                </div>
                
                <form id="subscriptionForm">
                    <div class="form-group">
                        <label for="subName">Funeral Home Name *</label>
                        <input type="text" id="subName" name="subName" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subEmail">Business Email *</label>
                        <input type="email" id="subEmail" name="subEmail" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subPhone">Phone Number *</label>
                        <input type="tel" id="subPhone" name="subPhone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subPlan">Selected Plan *</label>
                        <select id="subPlan" name="subPlan" required>
                            <option value="">Select a plan</option>
                            <option value="basic">Basic - $49/month</option>
                            <option value="professional">Professional - $99/month</option>
                            <option value="enterprise">Enterprise - $199/month</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="subAddress">Business Address</label>
                        <textarea id="subAddress" name="subAddress" placeholder="Street, City, State, ZIP"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="subMessage">Additional Information</label>
                        <textarea id="subMessage" name="subMessage" placeholder="Tell us about your funeral home and specific needs..."></textarea>
                    </div>
                    
                    <div class="form-footer">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i> Request Subscription
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Signup Modal -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>
                    <i class="fas fa-book-open"></i>
                    Join Wikibituary
                </h2>
                <button class="close-modal" onclick="closeModal('signupModal')">&times;</button>
            </div>
            
            <div class="modal-body">
                <div class="modal-tabs">
                    <button class="modal-tab active" data-tab="signup">Sign Up</button>
                    <button class="modal-tab" data-tab="login">Log In</button>
                </div>
                
                <!-- Success Message -->
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i>
                    <span id="successText"></span>
                </div>
                
                <!-- Sign Up Form -->
                <form id="signupForm" class="modal-form active">
                    <div class="form-group">
                        <label for="accountType">I am a:</label>
                        <select id="accountType" name="account_type" required>
                            <option value="">Select account type</option>
                            <option value="individual">Individual</option>
                            <option value="funeral_home">Funeral Home Professional</option>
                        </select>
                        <div class="error-message" id="accountTypeError"></div>
                    </div>
                    
                    <div class="form-group" id="funeralHomeGroup" style="display: none;">
                        <label for="funeralHomeName">Funeral Home Name</label>
                        <input type="text" id="funeralHomeName" name="funeral_home_name">
                        <div class="error-message" id="funeralHomeError"></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name *</label>
                            <input type="text" id="firstName" name="first_name" required>
                            <div class="error-message" id="firstNameError"></div>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name *</label>
                            <input type="text" id="lastName" name="last_name" required>
                            <div class="error-message" id="lastNameError"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                        <div class="error-message" id="emailError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required>
                        <div class="error-message" id="usernameError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required>
                        <div class="password-strength">
                            <span id="strengthText">Password strength</span>
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                        </div>
                        <div class="error-message" id="passwordError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password *</label>
                        <input type="password" id="confirmPassword" name="confirm_password" required>
                        <div class="error-message" id="confirmPasswordError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                        <div class="error-message" id="phoneError"></div>
                    </div>
                    
                    <div class="form-footer">
                        <button type="submit" class="submit-btn" id="signupSubmit">
                            Create Account
                        </button>
                        <div class="form-switch">
                            Already have an account? <a href="#" class="switch-to-login">Log In</a>
                        </div>
                    </div>
                </form>
                
                <!-- Login Form -->
                <form id="loginForm" class="modal-form">
                    <div class="form-group">
                        <label for="loginEmail">Email or Username *</label>
                        <input type="text" id="loginEmail" name="login_email" required>
                        <div class="error-message" id="loginEmailError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="loginPassword">Password *</label>
                        <input type="password" id="loginPassword" name="login_password" required>
                        <div class="error-message" id="loginPasswordError"></div>
                    </div>
                    
                    <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                        <label style="margin: 0;">
                            <input type="checkbox" name="remember_me"> Remember me
                        </label>
                        <a href="#" style="color: var(--accent); text-decoration: none; font-size: 0.9rem;">
                            Forgot password?
                        </a>
                    </div>
                    
                    <div class="form-footer">
                        <button type="submit" class="submit-btn" id="loginSubmit">
                            Log In
                        </button>
                        <div class="form-switch">
                            Don't have an account? <a href="#" class="switch-to-signup">Sign Up</a>
                        </div>
                    </div>
                    
                    <div class="social-login">
                        <div class="social-divider">
                            <span>Or continue with</span>
                        </div>
                        <div class="social-buttons">
                            <button type="button" class="social-btn google">
                                <i class="fab fa-google"></i>
                                Google
                            </button>
                            <button type="button" class="social-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                                Facebook
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Include JavaScript -->
    <script src="assets/js/live-chat.js"></script>
    <script src="assets/js/signup-modal.js"></script>
    <script>
        // Wikibituary Business Website JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all business functionality
            initializeForms();
            initializeModals();
            initializeReactions();
            initializeAuthButtons();
        });

        // Form handling
        function initializeForms() {
            // Contact form
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', handleContactForm);
            }

            // Subscription form
            const subscriptionForm = document.getElementById('subscriptionForm');
            if (subscriptionForm) {
                subscriptionForm.addEventListener('submit', handleSubscriptionForm);
            }

            // Login form
            const loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.addEventListener('submit', handleLoginForm);
            }

            // Signup form
            const signupForm = document.getElementById('signupForm');
            if (signupForm) {
                signupForm.addEventListener('submit', handleSignupForm);
            }
        }

        // Modal functions
        function initializeModals() {
            // Close modals when clicking outside
            window.addEventListener('click', function(event) {
                const modals = document.querySelectorAll('.modal');
                modals.forEach(modal => {
                    if (event.target === modal) {
                        modal.style.display = 'none';
                    }
                });
            });
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    closeModal(modal.id);
                }
            });
        }


        function openSubscriptionModal(plan) {
            const modal = document.getElementById('subscriptionModal');
            const planSelect = document.getElementById('subPlan');
            
            // Set the selected plan
            planSelect.value = plan;
            
            openModal('subscriptionModal');
        }

        // Form handlers
        function handleContactForm(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Validate required fields
            if (!data.name || !data.email || !data.inquiry || !data.message) {
                showError('contactForm', 'Please fill in all required fields.');
                return;
            }
            
            // Simulate form submission
            console.log('Contact form submitted:', data);
            showSuccess('contactForm', 'Thank you! We\'ll contact you within 24 hours to discuss your memorial needs.');
            
            // In a real implementation, this would send data to a server
            setTimeout(() => {
                e.target.reset();
                hideMessages('contactForm');
            }, 3000);
        }

        function handleSubscriptionForm(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Validate required fields
            if (!data.subName || !data.subEmail || !data.subPhone || !data.subPlan) {
                showError('subscriptionForm', 'Please fill in all required fields.');
                return;
            }
            
            // Simulate form submission
            console.log('Subscription form submitted:', data);
            showSuccess('subscriptionForm', 'Thank you! Your subscription request has been submitted. We\'ll contact you within 24 hours to complete setup.');
            
            // In a real implementation, this would send data to a server
            setTimeout(() => {
                e.target.reset();
                hideMessages('subscriptionForm');
                closeModal('subscriptionModal');
            }, 3000);
        }

        function handleLoginForm(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            // Simulate login validation
            if (email && password) {
                console.log('Login attempt:', { email, password });
                showSuccess('loginForm', 'Login successful! Redirecting to dashboard...');
                
                setTimeout(() => {
                    closeModal('loginModal');
                    // In a real app, redirect to dashboard
                    alert('In a complete implementation, you would be redirected to your dashboard.');
                }, 1500);
            } else {
                showError('loginForm', 'Please enter both email and password.');
            }
        }


        // Initialize auth buttons
        function initializeAuthButtons() {
            // The auth buttons now use data-action attributes set by PHP
            // The SignupModal class will handle the click events automatically
            console.log('Auth buttons initialized with PHP-generated data attributes');
        }


        // Reaction buttons interaction
        function initializeReactions() {
            const reactionButtons = document.querySelectorAll('.reaction-button');
            reactionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const count = parseInt(this.textContent.match(/\d+/)[0]);
                    
                    // Simple animation
                    this.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                    
                    // In a real app, this would send data to a server
                    console.log(`Reaction: ${icon.className} increased to ${count + 1}`);
                });
            });
        }

        // Business analytics (placeholder)
        function trackEvent(eventName, data) {
            console.log('Analytics Event:', eventName, data);
            // In a real implementation, this would send data to analytics service
        }

        // Track page views and interactions
        trackEvent('page_view', { page: 'homepage' });
    </script>

    <!-- Include Signup Modal -->
    <?php include 'includes/signup-modal.php'; ?>
</body>
</html>
