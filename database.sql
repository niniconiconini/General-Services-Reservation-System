-- Table structure rebuilt from the PHP insert queries (no real records)
CREATE DATABASE IF NOT EXISTS my1stdatabase;
USE my1stdatabase;

CREATE TABLE IF NOT EXISTS reservation (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `username` TEXT,
  `acttitle` TEXT,
  `actpurpose` TEXT,
  `actstart` TEXT,
  `actend` TEXT,
  `restype` TEXT,
  `res` TEXT
);

CREATE TABLE IF NOT EXISTS contactus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `fname` TEXT,
  `mname` TEXT,
  `lname` TEXT,
  `email` TEXT,
  `phone` TEXT,
  `message` TEXT
);

CREATE TABLE IF NOT EXISTS register (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `fname` TEXT,
  `mname` TEXT,
  `bdate` TEXT,
  `sex` TEXT,
  `lname` TEXT,
  `email` TEXT,
  `phone` TEXT,
  `position` TEXT,
  `dept` TEXT
);

CREATE TABLE IF NOT EXISTS signin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `username` TEXT,
  `password` TEXT
);
