-- MES CHAFB Web CS - SQLite Schema (secure rebuild)
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    username      TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,                -- bcrypt/argon2, never plain text
    full_name     TEXT NOT NULL,
    role          TEXT NOT NULL CHECK (role IN ('admin','staff')) DEFAULT 'staff',
    created_at    TEXT DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS occupants (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    name           TEXT NOT NULL,
    contact_number TEXT NOT NULL,
    qtr_no         TEXT NOT NULL,              -- e.g. P-132/10
    unit           TEXT DEFAULT 'MES CIVILIANS QTRS',
    email          TEXT,
    created_at     TEXT DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS complaints (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    token          TEXT UNIQUE NOT NULL,       -- public tracking token (no sequential IDs!)
    occupant_id    INTEGER REFERENCES occupants(id),
    subject        TEXT NOT NULL,
    description    TEXT NOT NULL,
    category       TEXT DEFAULT 'Civil',
    status         TEXT DEFAULT 'open' CHECK (status IN ('open','in_progress','closed')),
    remark         TEXT,
    created_on     TEXT DEFAULT (date('now')),
    closed_on      TEXT
);

CREATE TABLE IF NOT EXISTS otp_sessions (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    phone          TEXT NOT NULL,
    otp_hash       TEXT NOT NULL,               -- hashed OTP
    attempts       INTEGER DEFAULT 0,
    last_sent_at   TEXT,                        -- rate-limit: 60s cooldown
    sent_today     INTEGER DEFAULT 0,           -- rate-limit: daily cap
    expires_at     TEXT NOT NULL,
    verified       INTEGER DEFAULT 0
);

CREATE TABLE IF NOT EXISTS audit_log (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER,
    action     TEXT NOT NULL,
    ip         TEXT,
    created_at TEXT DEFAULT (datetime('now'))
);

-- Seed admin (password: admin123) and demo data
INSERT OR IGNORE INTO users (username, password_hash, full_name, role) VALUES
 ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Camp Admin', 'admin');

INSERT OR IGNORE INTO occupants (name, contact_number, qtr_no) VALUES
 ('Ramesh Kumar', '9845305846', 'P-22/01'),
 ('Suresh Singh', '9443535524', 'P-132/10'),
 ('Anil Verma', '9810209949', 'P-262/306'),
 ('Vikram Rao', '9403120116', 'Q-45/12');

INSERT OR IGNORE INTO complaints (token, occupant_id, subject, description, category, status) VALUES
 ('MES-2026-00A1F3', 1, 'Ceiling fan not working', 'Fan in main hall stopped working', 'Electrical', 'open'),
 ('MES-2026-7B2C9D', 2, 'Water leakage from bathroom', 'Seepage into below room', 'Civil', 'in_progress'),
 ('MES-2026-3E5F7A', 3, 'Street light not working', 'Pole no. 14 near gate is off', 'Electrical', 'closed');
