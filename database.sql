
-- 1. Roles
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL
);

-- 2. Users
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    role_id INT REFERENCES roles(id),
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    preferred_language VARCHAR(10) DEFAULT 'en',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Offices
CREATE TABLE offices (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(100),
    description TEXT
);

-- 4. Service Categories
CREATE TABLE service_categories (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- 5. Announcements
CREATE TABLE announcements (
    id SERIAL PRIMARY KEY,
    title_en VARCHAR(255) NOT NULL,
    title_or VARCHAR(255),
    title_am VARCHAR(255),
    title_ti VARCHAR(255),
    content_en TEXT NOT NULL,
    content_or TEXT,
    content_am TEXT,
    content_ti TEXT,
    category VARCHAR(50),
    is_published BOOLEAN DEFAULT FALSE,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Service Requests
CREATE TABLE service_requests (
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(id),
    category_id INT REFERENCES service_categories(id),
    office_id INT REFERENCES offices(id),
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Submitted',
    reference_number VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Request Status History
CREATE TABLE request_status_history (
    id SERIAL PRIMARY KEY,
    request_id INT REFERENCES service_requests(id),
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    remarks TEXT,
    updated_by INT REFERENCES users(id),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. Notifications
CREATE TABLE notifications (
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(id),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 9. Audit Logs
CREATE TABLE audit_logs (
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(id),
    action VARCHAR(100) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Data
INSERT INTO roles (name)
VALUES ('Student'), ('Staff'), ('Administrator');

INSERT INTO users (role_id, full_name, email, password_hash)
VALUES (
    3,
    'System Admin',
    'admin@mattu.edu.et',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'
);

INSERT INTO offices (name, location, description)
VALUES
('Registrar Office', 'Main Building, Room 101', 'Handles student records and transcripts.'),
('Student Affairs', 'Student Union Building', 'Manages student welfare and dormitory issues.');

INSERT INTO service_categories (name, description)
VALUES
('ID Assistance', 'Lost or damaged student ID cards.'),
('Document Request', 'Requesting official university documents.'),
('Dormitory Issues', 'Reporting facility issues in dormitories.');
