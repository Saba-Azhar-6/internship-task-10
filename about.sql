CREATE DATABASE IF NOT EXISTS cms_about_db;
USE cms_about_db;

CREATE TABLE about (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    mission TEXT NOT NULL,
    vision TEXT NOT NULL,
    image_url VARCHAR(500),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default record (id=1)
INSERT INTO about (company_name, description, mission, vision, image_url) VALUES (
    'InnovateHub Technologies',
    'We build innovative digital solutions for businesses of all sizes. From web development to AI integration, we deliver excellence.',
    'Empowering businesses with cutting-edge technology to achieve their goals.',
    'To become a globally recognized technology partner known for innovation and reliability.',
    'https://picsum.photos/seed/company/800/400'
);