-- Technofra Commercial Community Society website — database schema (MySQL / MariaDB)

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL,
  parent_id INT UNSIGNED NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_parent (parent_id),
  CONSTRAINT fk_cat_parent FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS digital_cards (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) NOT NULL UNIQUE,
  full_name VARCHAR(60) NOT NULL,
  designation VARCHAR(80) NOT NULL,
  photo VARCHAR(255) NULL,
  business_name VARCHAR(80) NOT NULL,
  category_id INT UNSIGNED NULL,
  logo VARCHAR(255) NULL,
  about VARCHAR(300) NULL,
  services TEXT NULL,                -- JSON array, up to 10
  mobile VARCHAR(10) NOT NULL,
  whatsapp VARCHAR(10) NULL,
  email VARCHAR(150) NOT NULL,
  website VARCHAR(255) NULL,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(80) NOT NULL,
  state VARCHAR(60) NOT NULL,
  pincode CHAR(6) NOT NULL,
  maps_link VARCHAR(500) NULL,
  facebook VARCHAR(255) NULL,
  instagram VARCHAR(255) NULL,
  linkedin VARCHAR(255) NULL,
  youtube VARCHAR(255) NULL,
  x_url VARCHAR(255) NULL,
  qr_path VARCHAR(255) NULL,
  consent_at DATETIME NULL,
  wants_physical_card TINYINT(1) NOT NULL DEFAULT 0,
  wants_listing TINYINT(1) NOT NULL DEFAULT 0,
  followed_up TINYINT(1) NOT NULL DEFAULT 0,
  followed_up_at DATETIME NULL,
  status ENUM('Live','Suspended') NOT NULL DEFAULT 'Live',
  ip VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_email (email),
  KEY idx_mobile (mobile),
  KEY idx_status (status),
  CONSTRAINT fk_card_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS businesses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  card_id INT UNSIGNED NULL,          -- set when the listing was requested from a digital card
  slug VARCHAR(120) NOT NULL UNIQUE,
  business_name VARCHAR(80) NOT NULL,
  owner_name VARCHAR(60) NOT NULL,
  category_id INT UNSIGNED NULL,
  subcategory_id INT UNSIGNED NULL,
  year_started SMALLINT NULL,
  about TEXT NOT NULL,
  services TEXT NULL,                -- JSON array
  mobile VARCHAR(10) NOT NULL,
  whatsapp VARCHAR(10) NULL,
  email VARCHAR(150) NOT NULL,
  website VARCHAR(255) NULL,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(80) NOT NULL,
  state VARCHAR(60) NOT NULL,
  pincode CHAR(6) NOT NULL,
  maps_link VARCHAR(500) NULL,
  hours TEXT NULL,                   -- JSON: {"mon":{"open":"09:00","close":"18:00"},"sun":null,...}
  gst_number VARCHAR(15) NULL,
  consent_at DATETIME NULL,
  status ENUM('Pending','Live','Rejected','Suspended') NOT NULL DEFAULT 'Pending',
  rejection_reason VARCHAR(500) NULL,
  approved_by INT UNSIGNED NULL,
  approved_at DATETIME NULL,
  resubmit_token CHAR(40) NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_status (status),
  KEY idx_city (city),
  KEY idx_cat (category_id),
  FULLTEXT KEY ft_search (business_name, about, services),
  KEY idx_card (card_id),
  CONSTRAINT fk_biz_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_biz_subcat FOREIGN KEY (subcategory_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_biz_card FOREIGN KEY (card_id) REFERENCES digital_cards(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS business_photos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  business_id INT UNSIGNED NOT NULL,
  type ENUM('logo','cover','gallery','proof') NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_biz (business_id, type),
  CONSTRAINT fk_photo_biz FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS search_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  keyword VARCHAR(150) NULL,
  category_id INT UNSIGNED NULL,
  category_name VARCHAR(100) NULL,
  city VARCHAR(80) NULL,
  results_count INT NOT NULL DEFAULT 0,
  ip VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('super','editor') NOT NULL DEFAULT 'editor',
  active TINYINT(1) NOT NULL DEFAULT 1,
  reset_token_hash CHAR(64) NULL,
  reset_expires DATETIME NULL,
  last_login DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NULL,
  admin_name VARCHAR(80) NOT NULL,
  action VARCHAR(40) NOT NULL,
  item_type VARCHAR(40) NOT NULL,
  item_id INT UNSIGNED NULL,
  details VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
  skey VARCHAR(60) PRIMARY KEY,
  svalue MEDIUMTEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rate_limits (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  action VARCHAR(40) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_ip_action (ip, action, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
