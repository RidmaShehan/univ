-- Frontend Content Management Tables
-- Add these tables to manage all frontend site content

USE mentor_admin;

-- Frontend Sections Table (for managing page sections)
CREATE TABLE IF NOT EXISTS `frontend_sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` varchar(50) NOT NULL,
  `section_key` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `meta_data` text DEFAULT NULL COMMENT 'JSON data for additional fields',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_section` (`page`, `section_key`),
  KEY `idx_page` (`page`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Statistics/Counts Table
CREATE TABLE IF NOT EXISTS `statistics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(100) NOT NULL,
  `value` int(11) NOT NULL DEFAULT 0,
  `icon` varchar(50) DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_order` (`order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Testimonials Table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `rating` int(11) DEFAULT 5,
  `order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_order` (`order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default frontend sections
INSERT INTO `frontend_sections` (`page`, `section_key`, `title`, `content`, `order`, `is_active`) VALUES
('home', 'hero_title', 'Hero Title', 'Learning Today,<br>Leading Tomorrow', 1, 1),
('home', 'hero_subtitle', 'Hero Subtitle', 'We are team of talented designers making websites with Bootstrap', 2, 1),
('home', 'hero_button_text', 'Hero Button Text', 'Get Started', 3, 1),
('home', 'hero_button_link', 'Hero Button Link', 'courses.php', 4, 1),
('home', 'about_title', 'About Title', 'Voluptatem dignissimos provident quasi corporis', 5, 1),
('home', 'about_subtitle', 'About Subtitle', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 6, 1),
('home', 'about_points', 'About Points', '["Ullamco laboris nisi ut aliquip ex ea commodo consequat.", "Duis aute irure dolor in reprehenderit in voluptate velit.", "Ullamco laboris nisi ut aliquip ex ea commodo consequat."]', 7, 1),
('footer', 'address', 'Address', 'A108 Adam Street, New York, NY 535022', 1, 1),
('footer', 'phone', 'Phone', '+1 5589 55488 55', 2, 1),
('footer', 'email', 'Email', 'info@example.com', 3, 1),
('footer', 'description', 'Footer Description', 'Education Bootstrap Template', 4, 1);

-- Insert default statistics
INSERT INTO `statistics` (`label`, `value`, `icon`, `order`, `is_active`) VALUES
('Students', 1232, 'fas fa-user-graduate', 1, 1),
('Courses', 64, 'fas fa-book', 2, 1),
('Events', 42, 'fas fa-calendar', 3, 1),
('Trainers', 24, 'fas fa-chalkboard-teacher', 4, 1);

-- Insert default testimonials
INSERT INTO `testimonials` (`name`, `position`, `content`, `avatar`, `rating`, `order`, `is_active`) VALUES
('Saul Goodman', 'Ceo & Founder', 'Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.', 'testimonials-1.jpg', 5, 1, 1),
('Sara Wilsson', 'Designer', 'Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.', 'testimonials-2.jpg', 5, 2, 1),
('Jena Karlis', 'Store Owner', 'Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.', 'testimonials-3.jpg', 5, 3, 1),
('Matt Brandon', 'Freelancer', 'Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.', 'testimonials-4.jpg', 5, 4, 1),
('John Larson', 'Entrepreneur', 'Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.', 'testimonials-5.jpg', 5, 5, 1);

