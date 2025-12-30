-- Wikibituary Database Schema
-- Complete database setup for the memorial platform

-- Create database
CREATE DATABASE IF NOT EXISTS wikibituary;
USE wikibituary;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    account_type ENUM('individual', 'funeral_home') DEFAULT 'individual',
    funeral_home_name VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    city VARCHAR(50) NULL,
    state VARCHAR(50) NULL,
    zip_code VARCHAR(20) NULL,
    country VARCHAR(50) DEFAULT 'USA',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(100) NULL
);

-- Subscription plans table
CREATE TABLE subscription_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    price_monthly DECIMAL(10,2) NOT NULL,
    price_yearly DECIMAL(10,2) NULL,
    max_memorials INT NOT NULL,
    features JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- User subscriptions table
CREATE TABLE user_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan_id INT NOT NULL,
    stripe_subscription_id VARCHAR(100) NULL,
    status ENUM('active', 'canceled', 'past_due', 'unpaid', 'incomplete') DEFAULT 'active',
    current_period_start TIMESTAMP NULL,
    current_period_end TIMESTAMP NULL,
    cancel_at_period_end BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES subscription_plans(id)
);

-- Memorials table
CREATE TABLE memorials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50) NULL,
    date_of_birth DATE NULL,
    date_of_passing DATE NULL,
    biography TEXT,
    photo_url VARCHAR(500) NULL,
    is_public BOOLEAN DEFAULT TRUE,
    custom_url VARCHAR(100) NULL,
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Memorial photos table
CREATE TABLE memorial_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    memorial_id INT NOT NULL,
    photo_url VARCHAR(500) NOT NULL,
    caption TEXT NULL,
    display_order INT DEFAULT 0,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (memorial_id) REFERENCES memorials(id) ON DELETE CASCADE
);

-- Memorial comments table
CREATE TABLE memorial_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    memorial_id INT NOT NULL,
    user_id INT NULL,
    author_name VARCHAR(100) NOT NULL,
    author_email VARCHAR(100) NULL,
    comment_text TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (memorial_id) REFERENCES memorials(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Memorial reactions table
CREATE TABLE memorial_reactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    memorial_id INT NOT NULL,
    user_id INT NULL,
    reaction_type ENUM('heart', 'pray', 'tear', 'flower') NOT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (memorial_id) REFERENCES memorials(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_reaction (memorial_id, user_id, reaction_type),
    UNIQUE KEY unique_ip_reaction (memorial_id, ip_address, reaction_type)
);

-- Payments table
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subscription_id INT NULL,
    stripe_payment_intent_id VARCHAR(100) NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    status ENUM('succeeded', 'pending', 'failed', 'canceled') DEFAULT 'pending',
    payment_method VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (subscription_id) REFERENCES user_subscriptions(id)
);

-- Contact inquiries table
CREATE TABLE contact_inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    company VARCHAR(100) NULL,
    inquiry_type ENUM('subscription', 'memorial', 'support', 'partnership', 'general') NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'in_progress', 'resolved') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default subscription plans
INSERT INTO subscription_plans (name, description, price_monthly, price_yearly, max_memorials, features) VALUES
('Basic', 'Perfect for small funeral homes', 49.00, 490.00, 10, '["Basic customization", "Photo galleries", "Standard support", "Email notifications"]'),
('Professional', 'Ideal for growing funeral homes', 99.00, 990.00, 25, '["Advanced customization", "Video tributes", "Priority support", "Memorial linking", "Custom branding"]'),
('Enterprise', 'For large funeral home chains', 199.00, 1990.00, 0, '["Full customization", "Video & audio tributes", "24/7 premium support", "Advanced analytics", "White-label options", "API access"]');

-- Insert sample memorial data
INSERT INTO users (username, email, password_hash, first_name, last_name, account_type, funeral_home_name, phone, city, state, zip_code, email_verified) VALUES
('admin', 'admin@wikibituary.com', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4/LewdBPj4', 'Admin', 'User', 'funeral_home', 'Wikibituary Demo', '555-0123', 'Springfield', 'IL', '62701', TRUE),
('johnson_fh', 'info@johnsonfh.com', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4/LewdBPj4', 'Sarah', 'Johnson', 'funeral_home', 'Johnson Funeral Home', '555-0456', 'Springfield', 'IL', '62701', TRUE);

INSERT INTO user_subscriptions (user_id, plan_id, status, current_period_start, current_period_end) VALUES
(1, 3, 'active', NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH)),
(2, 2, 'active', NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH));

INSERT INTO memorials (user_id, title, first_name, last_name, date_of_birth, date_of_passing, biography, photo_url, is_public) VALUES
(1, 'Eleanor Margaret Johnson', 'Eleanor', 'Johnson', '1935-04-12', '2023-09-08', 'Eleanor Margaret Johnson lived a life full of love, laughter, and purpose. Born in Springfield, she dedicated 35 years to teaching elementary school children, touching countless young lives with her patience and wisdom. An avid gardener, Eleanor cultivated a beautiful rose garden that was the envy of her neighborhood. She was also a talented painter, with several of her landscapes displayed in local galleries. Eleanor believed in community service, volunteering at the local food bank well into her retirement. She is survived by her three children, seven grandchildren, and two great-grandchildren who will continue to cherish her memory and the values she instilled in them.', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80', TRUE),
(1, 'Robert James Williams', 'Robert', 'Williams', '1942-03-15', '2023-08-22', 'Robert James Williams was a devoted husband, father, and grandfather who dedicated his life to serving his community. As a firefighter for 30 years, he saved countless lives and inspired many young people to follow in his footsteps. In his spare time, Robert was an accomplished woodworker, creating beautiful furniture and toys for his grandchildren. He was also passionate about fishing and spent many peaceful hours by the lake with his family. Robert\'s legacy lives on through his children and grandchildren, who continue to embody his values of service, integrity, and love for family.', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80', TRUE);

INSERT INTO memorial_comments (memorial_id, author_name, author_email, comment_text, is_approved) VALUES
(1, 'Sarah Mitchell', 'sarah.mitchell@email.com', 'Mrs. Johnson was my third grade teacher and she instilled in me a love of reading that has lasted my entire life. I\'ll always remember how she made each student feel special and capable.', TRUE),
(1, 'Michael Thompson', 'michael.thompson@email.com', 'Eleanor was the heart of our neighborhood. Her beautiful garden was a testament to her caring nature. She will be deeply missed by all who knew her.', TRUE),
(2, 'Captain Maria Santos', 'maria.santos@firedept.gov', 'Bob was not just a colleague, but a mentor and friend. His courage and dedication to the fire service inspired all of us. He will be deeply missed at Station 7.', TRUE);

INSERT INTO memorial_reactions (memorial_id, reaction_type, ip_address) VALUES
(1, 'heart', '192.168.1.1'),
(1, 'heart', '192.168.1.2'),
(1, 'pray', '192.168.1.3'),
(1, 'tear', '192.168.1.4'),
(2, 'heart', '192.168.1.5'),
(2, 'pray', '192.168.1.6');

-- Create indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_memorials_user_id ON memorials(user_id);
CREATE INDEX idx_memorials_public ON memorials(is_public);
CREATE INDEX idx_memorials_custom_url ON memorials(custom_url);
CREATE INDEX idx_memorial_comments_memorial_id ON memorial_comments(memorial_id);
CREATE INDEX idx_memorial_reactions_memorial_id ON memorial_reactions(memorial_id);
CREATE INDEX idx_user_subscriptions_user_id ON user_subscriptions(user_id);
CREATE INDEX idx_user_subscriptions_status ON user_subscriptions(status);
CREATE INDEX idx_contact_inquiries_status ON contact_inquiries(status);
CREATE INDEX idx_contact_inquiries_created_at ON contact_inquiries(created_at);

-- Create views for common queries
CREATE VIEW active_subscriptions AS
SELECT 
    us.id,
    us.user_id,
    u.username,
    u.email,
    u.funeral_home_name,
    sp.name as plan_name,
    sp.price_monthly,
    sp.max_memorials,
    us.status,
    us.current_period_end
FROM user_subscriptions us
JOIN users u ON us.user_id = u.id
JOIN subscription_plans sp ON us.plan_id = sp.id
WHERE us.status = 'active';

CREATE VIEW memorial_stats AS
SELECT 
    m.id,
    m.title,
    m.first_name,
    m.last_name,
    m.views_count,
    COUNT(DISTINCT mc.id) as comment_count,
    COUNT(DISTINCT mr.id) as reaction_count,
    u.funeral_home_name
FROM memorials m
LEFT JOIN memorial_comments mc ON m.id = mc.memorial_id AND mc.is_approved = TRUE
LEFT JOIN memorial_reactions mr ON m.id = mr.memorial_id
LEFT JOIN users u ON m.user_id = u.id
WHERE m.is_public = TRUE
GROUP BY m.id, m.title, m.first_name, m.last_name, m.views_count, u.funeral_home_name;

-- Live Chat System Tables
CREATE TABLE live_chat_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    user_name VARCHAR(100) NOT NULL,
    user_email VARCHAR(100) NULL,
    session_status ENUM('active', 'waiting', 'closed', 'resolved') DEFAULT 'active',
    assigned_agent_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_message_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_agent_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE live_chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    sender_id INT NULL, -- NULL for anonymous users
    sender_type ENUM('user', 'agent', 'system') NOT NULL,
    message_text TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES live_chat_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE chat_agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    is_online BOOLEAN DEFAULT FALSE,
    max_sessions INT DEFAULT 5,
    current_sessions INT DEFAULT 0,
    last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample chat agent
INSERT INTO chat_agents (user_id, is_online, max_sessions) VALUES
(1, TRUE, 10);

-- Create indexes for better performance
CREATE INDEX idx_live_chat_sessions_status ON live_chat_sessions(session_status);
CREATE INDEX idx_live_chat_sessions_user_id ON live_chat_sessions(user_id);
CREATE INDEX idx_live_chat_sessions_agent_id ON live_chat_sessions(assigned_agent_id);
CREATE INDEX idx_live_chat_messages_session_id ON live_chat_messages(session_id);
CREATE INDEX idx_live_chat_messages_created_at ON live_chat_messages(created_at);
CREATE INDEX idx_chat_agents_online ON chat_agents(is_online);

-- Legal Compliance Tracking Tables
CREATE TABLE legal_acceptances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    document_type ENUM('privacy_policy', 'terms_of_service', 'cookie_policy') NOT NULL,
    version VARCHAR(20) NOT NULL,
    accepted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE content_removal_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_type ENUM('copyright', 'privacy', 'defamation', 'other') NOT NULL,
    requester_name VARCHAR(100) NOT NULL,
    requester_email VARCHAR(100) NOT NULL,
    requester_relationship VARCHAR(100),
    memorial_id INT NULL,
    content_description TEXT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'under_review', 'approved', 'denied') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (memorial_id) REFERENCES memorials(id) ON DELETE SET NULL
);

-- Create indexes for legal compliance tables
CREATE INDEX idx_legal_acceptances_user_id ON legal_acceptances(user_id);
CREATE INDEX idx_legal_acceptances_document_type ON legal_acceptances(document_type);
CREATE INDEX idx_legal_acceptances_accepted_at ON legal_acceptances(accepted_at);
CREATE INDEX idx_content_removal_requests_status ON content_removal_requests(status);
CREATE INDEX idx_content_removal_requests_memorial_id ON content_removal_requests(memorial_id);
CREATE INDEX idx_content_removal_requests_created_at ON content_removal_requests(created_at);

-- Grant permissions (adjust as needed for your setup)
-- GRANT ALL PRIVILEGES ON wikibituary.* TO 'wikibituary_user'@'localhost' IDENTIFIED BY 'secure_password';
-- FLUSH PRIVILEGES;
