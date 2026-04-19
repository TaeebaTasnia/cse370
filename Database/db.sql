DROP DATABASE IF EXISTS BUS_TICKET;
CREATE DATABASE BUS_TICKET;

USE BUS_TICKET;

-- set the default character set to utf8mb4_unicode_ci
ALTER DATABASE BUS_TICKET CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- create the tables
CREATE TABLE user (
    user_id INT NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address VARCHAR(1024) NOT NULL,
    PRIMARY KEY (user_id)
)  ENGINE=INNODB;

CREATE TABLE driver
(
  age INT NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (user_id),
  FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE General
(
  user_id INT NOT NULL,
  PRIMARY KEY (user_id),
  FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE Admin
(
  admin_id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (admin_id)
) ENGINE=INNODB;

CREATE TABLE Bus_schedule
(
  schedule_id INT NOT NULL AUTO_INCREMENT,
  fare INT NOT NULL,
  route VARCHAR(1024) NOT NULL,
  distance INT NOT NULL,
  departure_time DATETIME NOT NULL,
  arrival_time DATETIME NOT NULL,
  admin_id INT,
  PRIMARY KEY (schedule_id),
  FOREIGN KEY (admin_id) REFERENCES Admin(admin_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE User_phone_numbers
(
  phone_number VARCHAR(15) NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (phone_number, user_id),
  FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE Bus
(
  bus_id INT NOT NULL AUTO_INCREMENT,
  bus_type VARCHAR(100) NOT NULL,
  bus_no VARCHAR(50) NOT NULL,
  capacity INT NOT NULL,
  admin_id INT,
  PRIMARY KEY (bus_id),
  FOREIGN KEY (admin_id) REFERENCES Admin(admin_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE drives
(
  user_id INT NOT NULL,
  bus_id INT NOT NULL,
  PRIMARY KEY (user_id, bus_id),
  FOREIGN KEY (user_id) REFERENCES driver(user_id) ON DELETE CASCADE,
  FOREIGN KEY (bus_id) REFERENCES Bus(bus_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE bus_schedule_junction
(
  schedule_id INT NOT NULL,
  bus_id INT NOT NULL,
  PRIMARY KEY (schedule_id, bus_id),
  FOREIGN KEY (schedule_id) REFERENCES Bus_schedule(schedule_id) ON DELETE CASCADE,
  FOREIGN KEY (bus_id) REFERENCES Bus(bus_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE Ticket
(
  ticket_id INT NOT NULL AUTO_INCREMENT,
  user_id INT,
  bus_id INT NOT NULL,
  schedule_id INT NOT NULL,
  refunduser_id INT DEFAULT NULL,
  PRIMARY KEY (ticket_id),
  FOREIGN KEY (user_id) REFERENCES User(user_id) ON DELETE CASCADE,
  FOREIGN KEY (refunduser_id) REFERENCES User(user_id) ON DELETE CASCADE,
  FOREIGN KEY (schedule_id) REFERENCES Bus_schedule(schedule_id) ON DELETE CASCADE,
  FOREIGN KEY (bus_id) REFERENCES Bus(bus_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE Seat
(
    seat_id INT NOT NULL AUTO_INCREMENT,
    seat_number INT NOT NULL,
    bus_id INT NOT NULL,
    schedule_id INT NOT NULL,
    admin_id INT DEFAULT NULL,
    ticket_id INT DEFAULT NULL,
    PRIMARY KEY (seat_id),
    FOREIGN KEY (admin_id) REFERENCES Admin(admin_id) ON DELETE CASCADE,
    FOREIGN KEY (bus_id) REFERENCES Bus(bus_id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES Bus_schedule(schedule_id) ON DELETE CASCADE,
    FOREIGN KEY (ticket_id) REFERENCES Ticket(ticket_id) ON DELETE CASCADE
) ENGINE=INNODB;

CREATE TABLE review
(
  review_id INT NOT NULL AUTO_INCREMENT,
  rating FLOAT NOT NULL,
  review_date DATETIME NOT NULL,
  review_text VARCHAR(10240) NOT NULL,
  ticket_id INT NOT NULL,
  PRIMARY KEY (review_id),
  FOREIGN KEY (ticket_id) REFERENCES Ticket(ticket_id) ON DELETE CASCADE
) ENGINE=INNODB;