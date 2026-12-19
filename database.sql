CREATE DATABASE IF NOT EXISTS lost_and_found
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lost_and_found;

CREATE TABLE IF NOT EXISTS items_reports (
  report_id    INT AUTO_INCREMENT PRIMARY KEY,
  report_type  VARCHAR(10)  NOT NULL,            -- 'Lost' or 'Found'
  item_name    VARCHAR(100) NOT NULL,
  description  TEXT,
  location     VARCHAR(100) NOT NULL,
  report_date  DATE         NOT NULL,
  contact_info VARCHAR(100) NOT NULL,
  CONSTRAINT chk_type CHECK (report_type IN ('Lost','Found')),
  INDEX idx_type (report_type),
  INDEX idx_name (item_name)
) ENGINE=InnoDB;

-- بيانات تجريبية
INSERT INTO items_reports (report_type, item_name, description, location, report_date, contact_info) VALUES
('Lost',  'Black wallet', 'Leather, contains a student ID card', 'Library building', CURDATE(), '0500000000'),
('Found', 'Car keys', 'Blue keychain', 'Cafeteria', CURDATE(), 's442000000@st.uqu.edu.sa');
