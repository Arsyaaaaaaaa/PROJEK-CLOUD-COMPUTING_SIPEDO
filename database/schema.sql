CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
 role ENUM('donatur','staff','admin') NOT NULL DEFAULT 'donatur',
 initials VARCHAR(16), color VARCHAR(30), photo VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE staff_profiles (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL UNIQUE,
 kode VARCHAR(40) NOT NULL UNIQUE, jabatan VARCHAR(120), joined_at DATE, status ENUM('active','inactive') NOT NULL,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE programs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(40) NOT NULL UNIQUE, name VARCHAR(200) NOT NULL,
 description TEXT, category VARCHAR(100), target DECIMAL(18,2) NOT NULL, collected DECIMAL(18,2) NOT NULL DEFAULT 0,
 pct DECIMAL(6,2) NOT NULL DEFAULT 0, deadline DATE, status VARCHAR(20) NOT NULL, image VARCHAR(255), gradient VARCHAR(255),
 created_by INT UNSIGNED NOT NULL, FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE donations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(40) NOT NULL UNIQUE,
 user_id INT UNSIGNED NOT NULL, program_id INT UNSIGNED NOT NULL, amount DECIMAL(18,2) NOT NULL,
 method VARCHAR(80) NOT NULL, proof VARCHAR(255), status ENUM('pending','verified','rejected') DEFAULT 'pending',
 donated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, processed_by INT UNSIGNED, processed_at DATETIME, note TEXT,
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(program_id) REFERENCES programs(id),
 FOREIGN KEY(processed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE activity_logs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED, actor_name VARCHAR(150), role VARCHAR(20),
 description TEXT, ref VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE settings (
 `key` VARCHAR(80) PRIMARY KEY, value TEXT, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `program_staff` (
        `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
        `program_id` int UNSIGNED NOT NULL,
        `staff_id` int UNSIGNED NOT NULL,
        `added_by` int UNSIGNED NOT NULL,
        `role_in_program` varchar(80) NOT NULL DEFAULT 'Anggota',
        `joined_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uq_program_staff` (`program_id`,`staff_id`),
        KEY `idx_ps_program` (`program_id`),
        KEY `idx_ps_staff` (`staff_id`),
        CONSTRAINT `fk_ps_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_ps_staff` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_ps_added_by` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
