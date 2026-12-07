PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL CHECK (length(trim(name)) BETWEEN 1 AND 120),
    email TEXT NOT NULL COLLATE NOCASE UNIQUE CHECK (length(email) <= 254),
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')),
    auth_version INTEGER NOT NULL DEFAULT 0 CHECK (auth_version >= 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL CHECK (length(trim(name)) BETWEEN 1 AND 120),
    first_name TEXT NOT NULL CHECK (length(trim(first_name)) BETWEEN 1 AND 120),
    phone TEXT NOT NULL CHECK (length(trim(phone)) BETWEEN 1 AND 40),
    email TEXT,
    address TEXT,
    cin_number TEXT UNIQUE,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT
);

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL COLLATE NOCASE UNIQUE CHECK (length(trim(name)) BETWEEN 1 AND 100),
    description TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    registration TEXT NOT NULL COLLATE NOCASE UNIQUE,
    brand TEXT NOT NULL,
    model TEXT NOT NULL,
    year INTEGER NOT NULL CHECK (year BETWEEN 1900 AND 2200),
    seats INTEGER NOT NULL CHECK (seats > 0),
    fuel_type TEXT NOT NULL,
    transmission TEXT NOT NULL CHECK (transmission IN ('manuelle', 'automatique')),
    daily_price INTEGER NOT NULL CHECK (daily_price > 0),
    photo TEXT,
    status TEXT NOT NULL DEFAULT 'disponible'
        CHECK (status IN ('disponible', 'maintenance', 'archive')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT,
    archived_status TEXT CHECK (archived_status IS NULL OR archived_status IN ('disponible', 'maintenance')),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    status TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (status IN ('en_attente', 'confirmee', 'active', 'terminee', 'annulee')),
    total INTEGER NOT NULL DEFAULT 0 CHECK (total >= 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS order_lines (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    start_date TEXT NOT NULL,
    end_date TEXT NOT NULL,
    daily_price INTEGER NOT NULL CHECK (daily_price > 0),
    CHECK (date(start_date) IS NOT NULL AND date(end_date) IS NOT NULL AND date(start_date) < date(end_date)),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS rental_contracts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL UNIQUE,
    contract_number TEXT NOT NULL UNIQUE,
    departure_mileage INTEGER CHECK (departure_mileage IS NULL OR departure_mileage >= 0),
    terms TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    amount INTEGER NOT NULL CHECK (amount > 0),
    payment_method TEXT NOT NULL
        CHECK (payment_method IN ('especes', 'mvola', 'orange_money', 'airtel_money')),
    payment_date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS returns (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL UNIQUE,
    return_date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    mileage INTEGER CHECK (mileage IS NULL OR mileage >= 0),
    vehicle_condition TEXT NOT NULL,
    damages TEXT,
    extra_fee INTEGER NOT NULL DEFAULT 0 CHECK (extra_fee >= 0),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    action TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_customers_name ON customers(name COLLATE NOCASE, first_name COLLATE NOCASE);
CREATE INDEX IF NOT EXISTS idx_customers_phone ON customers(phone);
CREATE INDEX IF NOT EXISTS idx_orders_customer ON orders(customer_id);
CREATE INDEX IF NOT EXISTS idx_orders_user ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_order_lines_product_period ON order_lines(product_id, start_date, end_date);
CREATE INDEX IF NOT EXISTS idx_payments_order ON payments(order_id);
CREATE INDEX IF NOT EXISTS idx_audit_logs_user_date ON audit_logs(user_id, created_at);
CREATE INDEX IF NOT EXISTS idx_password_reset_user_created ON password_reset_tokens(user_id, created_at);

DROP TRIGGER IF EXISTS prevent_overlapping_order_line_insert;
DROP TRIGGER IF EXISTS prevent_overlapping_order_line_update;
DROP TRIGGER IF EXISTS prevent_overlapping_order_confirmation;

CREATE TRIGGER prevent_overlapping_order_line_insert
BEFORE INSERT ON order_lines
WHEN EXISTS (
    SELECT 1
    FROM order_lines existing_line
    JOIN orders existing_order ON existing_order.id = existing_line.order_id
    JOIN orders new_order ON new_order.id = NEW.order_id
    WHERE existing_line.product_id = NEW.product_id
      AND existing_order.status IN ('confirmee', 'active')
      AND new_order.status IN ('confirmee', 'active')
      AND date(existing_line.start_date) < date(NEW.end_date)
      AND date(existing_line.end_date) > date(NEW.start_date)
)
BEGIN
    SELECT RAISE(ABORT, 'vehicle_period_conflict');
END;

CREATE TRIGGER prevent_overlapping_order_line_update
BEFORE UPDATE OF product_id, order_id, start_date, end_date ON order_lines
WHEN EXISTS (
    SELECT 1
    FROM order_lines existing_line
    JOIN orders existing_order ON existing_order.id = existing_line.order_id
    JOIN orders new_order ON new_order.id = NEW.order_id
    WHERE existing_line.id <> NEW.id
      AND existing_line.product_id = NEW.product_id
      AND existing_order.status IN ('confirmee', 'active')
      AND new_order.status IN ('confirmee', 'active')
      AND date(existing_line.start_date) < date(NEW.end_date)
      AND date(existing_line.end_date) > date(NEW.start_date)
)
BEGIN
    SELECT RAISE(ABORT, 'vehicle_period_conflict');
END;

CREATE TRIGGER prevent_overlapping_order_confirmation
BEFORE UPDATE OF status ON orders
WHEN NEW.status IN ('confirmee', 'active')
AND EXISTS (
    SELECT 1
    FROM order_lines new_line
    JOIN order_lines existing_line ON existing_line.product_id = new_line.product_id
    JOIN orders existing_order ON existing_order.id = existing_line.order_id
    WHERE new_line.order_id = NEW.id
      AND existing_order.id <> NEW.id
      AND existing_order.status IN ('confirmee', 'active')
      AND date(existing_line.start_date) < date(new_line.end_date)
      AND date(existing_line.end_date) > date(new_line.start_date)
)
BEGIN
    SELECT RAISE(ABORT, 'vehicle_period_conflict');
END;
