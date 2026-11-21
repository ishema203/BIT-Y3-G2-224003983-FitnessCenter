-- Fitness Center Membership System - schema (3NF)

USE fitness_center;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE members (
  member_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  phone      VARCHAR(20)  NOT NULL,
  email      VARCHAR(120) NOT NULL UNIQUE,
  join_date  DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE trainers (
  trainer_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  specialization VARCHAR(100) NOT NULL,
  phone          VARCHAR(20)  NOT NULL,
  email          VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE subscriptions (
  subscription_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id       INT UNSIGNED NOT NULL,
  plan_name       VARCHAR(40)  NOT NULL,
  start_date      DATE NOT NULL,
  end_date        DATE NOT NULL,
  amount          DECIMAL(10,2) NOT NULL,
  
  status          ENUM('active','expired','cancelled') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_sub_member FOREIGN KEY (member_id) REFERENCES members(member_id)
  ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT chk_dates CHECK (end_date >= start_date),
  INDEX idx_sub_member (member_id)
) ENGINE=InnoDB;

CREATE TABLE attendance (
  attendance_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id       INT UNSIGNED NOT NULL,
  attendance_date DATE NOT NULL,
  check_in_time   TIME NOT NULL,
  check_out_time  TIME NULL,

  CONSTRAINT fk_att_member FOREIGN KEY (member_id) REFERENCES members(member_id)
  ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT uq_att_member_day UNIQUE (member_id, attendance_date),
  CONSTRAINT chk_att_times CHECK (check_out_time IS NULL OR check_out_time > check_in_time),
  INDEX idx_att_date (attendance_date)
) ENGINE=InnoDB;
