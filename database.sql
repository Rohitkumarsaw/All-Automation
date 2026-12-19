SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(25) DEFAULT NULL,
    company VARCHAR(150) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    status ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    whatsapp VARCHAR(25) NOT NULL,
    email VARCHAR(160) DEFAULT NULL,
    service_interest VARCHAR(150) DEFAULT NULL,
    budget_tier VARCHAR(100) DEFAULT NULL,
    message TEXT,
    source_page VARCHAR(60) DEFAULT 'home',
    status ENUM('new','contacted','proposal','won','lost') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    category VARCHAR(80) DEFAULT 'automation',
    short_desc VARCHAR(255) NOT NULL,
    starting_price DECIMAL(10,2) DEFAULT 0.00,
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    service_type VARCHAR(100) DEFAULT NULL,
    status ENUM('planning','in_progress','review','completed','paused') DEFAULT 'planning',
    progress INT DEFAULT 0,
    staging_url VARCHAR(255) DEFAULT NULL,
    repo_url VARCHAR(255) DEFAULT NULL,
    due_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS milestones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    status ENUM('pending','in_progress','done') DEFAULT 'pending',
    due_date DATE DEFAULT NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT DEFAULT NULL,
    subject VARCHAR(200) NOT NULL,
    priority ENUM('low','medium','high') DEFAULT 'medium',
    status ENUM('open','in_progress','resolved','closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS ticket_replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT DEFAULT NULL,
    invoice_no VARCHAR(50) NOT NULL UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('unpaid','paid','cancelled') DEFAULT 'unpaid',
    due_date DATE DEFAULT NULL,
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(120) NOT NULL,
    company VARCHAR(150) DEFAULT NULL,
    quote TEXT NOT NULL,
    is_sample TINYINT(1) DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT
);

CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(120) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, phone, company, password_hash, role) VALUES
('Admin', 'admin@allautomation.in', '+919257796174', 'All Automation', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Demo Client', 'demo@allautomation.in', '+919876543210', 'Sample Business Pvt Ltd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'All Automation'),
('business_email', 'info@allautomation.in'),
('whatsapp_number', '919257796174'),
('location', 'Patna, Bihar, India'),
('gstin_udyam', 'Add GSTIN / Udyam Number'),
('uptime_target', '99.9% target');

INSERT INTO services (title, slug, category, short_desc, starting_price, is_featured, sort_order) VALUES
('Starter Automation & Landing Page', 'starter-automation', 'starter', 'Fast responsive website with WhatsApp lead capture and basic workflow setup.', 5000.00, 1, 1),
('AI Voice & Calling Agent', 'ai-voice-agent', 'ai', 'Automated fee reminders, appointment calls, and lead qualification with clear AI disclosure.', 15000.00, 1, 2),
('Custom Web Platform', 'custom-web-platform', 'web', 'Bespoke PHP/MySQL or modern web applications built for speed and security.', 25000.00, 1, 3),
('ERP, CRM & Workflow Automation', 'erp-crm-automation', 'automation', 'Connect billing, inventory, WhatsApp alerts, and admin dashboards in one system.', 35000.00, 1, 4);

INSERT INTO faqs (question, answer, sort_order) VALUES
('What is your typical delivery timeline?', 'Starter pages and single workflow automations typically take 1 to 2 weeks. Larger portals and ERP systems generally take 4 to 6 weeks.', 1),
('Do I get full ownership of the code and database?', 'Yes. Once milestones are completed, you retain full ownership of your source code and database.', 2),
('How does support work after launch?', 'We include 30 days of post-launch bug-fix support. Ongoing maintenance plans are available with target response times defined in your agreement.', 3);

SET FOREIGN_KEY_CHECKS=1;
