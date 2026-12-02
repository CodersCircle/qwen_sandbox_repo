-- MES CHAFB Web CS - MySQL Schema (for XAMPP/Zenvix phpMyAdmin import)
-- Import: phpMyAdmin -> New DB "webcs" -> Import this file
-- Login after import: admin / admin123
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- MES CHAFB Web CS - SQLite Schema (secure rebuild)
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,                -- bcrypt/argon2, never plain text
    full_name     VARCHAR(100) NOT NULL,
    role          ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS occupants (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    name           TEXT NOT NULL,
    contact_number TEXT NOT NULL,
    qtr_no         TEXT NOT NULL,              -- e.g. P-132/10
    unit           TEXT DEFAULT 'MES CIVILIANS QTRS',
    email          TEXT,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS complaints (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    token          VARCHAR(50) UNIQUE NOT NULL,       -- public tracking token (no sequential IDs!)
    occupant_id    INTEGER REFERENCES occupants(id),
    subject        TEXT NOT NULL,
    description    TEXT NOT NULL,
    category       TEXT DEFAULT 'Civil',
    status         ENUM('open','in_progress','closed') DEFAULT 'open',
    remark         TEXT,
    created_on     DATE DEFAULT (CURRENT_DATE),
    closed_on      TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS otp_sessions (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    phone          TEXT NOT NULL,
    otp_hash       TEXT NOT NULL,               -- hashed OTP
    attempts       INTEGER DEFAULT 0,
    last_sent_at   TEXT,                        -- rate-limit: 60s cooldown
    sent_today     INTEGER DEFAULT 0,           -- rate-limit: daily cap
    expires_at     TEXT NOT NULL,
    verified       INTEGER DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS audit_log (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INTEGER,
    action     TEXT NOT NULL,
    ip         TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed admin (password: admin123) and demo data
INSERT IGNORE INTO users (username, password_hash, full_name, role) VALUES
 ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Camp Admin', 'admin') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO occupants (name, contact_number, qtr_no) VALUES
 ('Ramesh Kumar', '9845305846', 'P-22/01'),
 ('Suresh Singh', '9443535524', 'P-132/10'),
 ('Anil Verma', '9810209949', 'P-262/306'),
 ('Vikram Rao', '9403120116', 'Q-45/12') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO complaints (token, occupant_id, subject, description, category, status) VALUES
 ('MES-2026-00A1F3', 1, 'Ceiling fan not working', 'Fan in main hall stopped working', 'Electrical', 'open'),
 ('MES-2026-7B2C9D', 2, 'Water leakage from bathroom', 'Seepage into below room', 'Civil', 'in_progress'),
 ('MES-2026-3E5F7A', 3, 'Street light not working', 'Pole no. 14 near gate is off', 'Electrical', 'closed') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
