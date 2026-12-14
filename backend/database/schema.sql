CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 full_name VARCHAR(100) NOT NULL,
 role ENUM('admin') NOT NULL DEFAULT 'admin',
 is_active BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS vehicles (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 license_plate VARCHAR(20) NOT NULL UNIQUE,
 vehicle_type ENUM('car','motorcycle','other') NOT NULL,
 brand VARCHAR(100) NULL,
 color VARCHAR(50) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS violation_types (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(20) NOT NULL UNIQUE,
 name VARCHAR(255) NOT NULL,
 description TEXT NULL,
 reference_fine DECIMAL(12,0) NOT NULL CHECK (reference_fine >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS violations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 vehicle_id INT UNSIGNED NOT NULL,
 violation_type_id INT UNSIGNED NOT NULL,
 created_by INT UNSIGNED NOT NULL,
 occurred_at DATETIME NOT NULL,
 location VARCHAR(255) NOT NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 fine_amount DECIMAL(12,0) NOT NULL CHECK (fine_amount >= 0),
 status ENUM('pending','processed') NOT NULL DEFAULT 'pending',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_occurred (occurred_at),
 INDEX idx_status_date (status, occurred_at),
 CONSTRAINT fk_violation_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE RESTRICT,
 CONSTRAINT fk_violation_type FOREIGN KEY (violation_type_id) REFERENCES violation_types(id) ON DELETE RESTRICT,
 CONSTRAINT fk_violation_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CHECK ((latitude IS NULL AND longitude IS NULL) OR (latitude IS NOT NULL AND longitude IS NOT NULL AND latitude BETWEEN -90 AND 90 AND longitude BETWEEN -180 AND 180))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS violation_evidence (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 violation_id INT UNSIGNED NOT NULL,
 file_path VARCHAR(255) NOT NULL,
 uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_evidence_violation FOREIGN KEY (violation_id) REFERENCES violations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
