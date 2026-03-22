/* =========================================
   OPTIONAL: DROP EXISTING TABLES (RESET)
========================================= */

DROP TABLE IF EXISTS csv_rows;
DROP TABLE IF EXISTS files;
DROP TABLE IF EXISTS patterns;


/* =========================================
   1️⃣ CREATE DATABASE
========================================= */

CREATE DATABASE IF NOT EXISTS csv_database
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE csv_database;


/* =========================================
   2️⃣ PATTERNS TABLE
========================================= */

CREATE TABLE patterns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    column_count INT NOT NULL,
    
    signature VARCHAR(1500) NOT NULL,
    
    pattern_hash CHAR(32) NOT NULL UNIQUE,
    
    pattern_name VARCHAR(255) NOT NULL DEFAULT 'Uncategorized',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


/* =========================================
   3️⃣ FILES TABLE
========================================= */

CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    file_name VARCHAR(255) NOT NULL,
    
    pattern_id INT NOT NULL,
    
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_files_pattern
        FOREIGN KEY (pattern_id)
        REFERENCES patterns(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


/* =========================================
   4️⃣ CSV_ROWS TABLE
========================================= */

CREATE TABLE csv_rows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    file_id INT NOT NULL,
    
    row_data JSON NOT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_rows_file
        FOREIGN KEY (file_id)
        REFERENCES files(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


/* =========================================
   5️⃣ PERFORMANCE INDEXES
========================================= */

CREATE INDEX idx_pattern_hash ON patterns(pattern_hash);
CREATE INDEX idx_files_pattern_id ON files(pattern_id);
CREATE INDEX idx_rows_file_id ON csv_rows(file_id);