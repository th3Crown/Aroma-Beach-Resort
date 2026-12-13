CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  mobile VARCHAR(20) NOT NULL DEFAULT '',
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NULL,
  google_id VARCHAR(64) NULL UNIQUE,
  role ENUM('customer','staff','admin') NOT NULL DEFAULT 'customer',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE accommodations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('room','cottage') NOT NULL,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  capacity SMALLINT NOT NULL,
  rate DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  status ENUM('active','inactive') NOT NULL DEFAULT 'active'
);

CREATE TABLE packages (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, description TEXT,
  inclusions TEXT, price DECIMAL(10,2) NOT NULL, status ENUM('active','inactive') NOT NULL DEFAULT 'active'
);
CREATE TABLE facilities (
  id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, description TEXT, image VARCHAR(255)
);
CREATE TABLE policies (
  id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, body TEXT NOT NULL, sort_order INT NOT NULL DEFAULT 0
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code CHAR(8) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  accommodation_id INT NOT NULL,
  package_id INT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  guests SMALLINT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  notes VARCHAR(500) NULL,
  status ENUM('pending_payment','pending','confirmed','rejected','cancelled','completed') NOT NULL DEFAULT 'pending_payment',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_availability (accommodation_id, check_in, check_out, status),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (accommodation_id) REFERENCES accommodations(id),
  FOREIGN KEY (package_id) REFERENCES packages(id)
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reservation_id INT NOT NULL,
  checkout_id VARCHAR(80) NOT NULL UNIQUE,
  payment_ref VARCHAR(80) NULL,
  amount DECIMAL(10,2) NOT NULL,
  status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  paid_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);

CREATE TABLE refunds (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  reason VARCHAR(255),
  gateway_ref VARCHAR(80),
  status ENUM('processing','refunded','failed') NOT NULL DEFAULT 'processing',
  approved_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (payment_id) REFERENCES payments(id),
  FOREIGN KEY (approved_by) REFERENCES users(id)
);

CREATE TABLE change_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reservation_id INT NOT NULL,
  type ENUM('cancel','reschedule') NOT NULL,
  new_check_in DATE NULL,
  new_check_out DATE NULL,
  reason VARCHAR(255),
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  handled_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (reservation_id) REFERENCES reservations(id),
  FOREIGN KEY (handled_by) REFERENCES users(id)
);
