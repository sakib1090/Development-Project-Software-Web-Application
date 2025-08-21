BookHaven Web Application
Overview
BookHaven is a web application for a bookstore, featuring a Home Page with a drop-down navigation menu, a sliding banner, and a contact form, a Registration Page with form validation, and individual pages for book categories (Fiction, Non-Fiction, Sci-Fi, Mystery). It is built using HTML, CSS, Bootstrap, JavaScript, PHP, and MySQL for dynamic form processing and data storage.
Setup Instructions

Prerequisites:

A web browser (Chrome, Firefox, etc.).
XAMPP for local development (includes Apache, MySQL, PHP) or a hosting provider like 000webhost for online deployment.
MySQL database access (via phpMyAdmin or command line).


Local Setup (XAMPP):

Download and install XAMPP from apachefriends.org.

Place all project files (index.php, register.php, fiction.html, nonfiction.html, scifi.html, mystery.html, styles.css, script.js, db.php) in C:\xampp\htdocs\bookhaven.

Start Apache and MySQL in the XAMPP Control Panel.

Create a MySQL database named bookhaven_db in phpMyAdmin (http://localhost/phpmyadmin).

Run the following SQL to create tables:
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    address TEXT NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


Create an Uploads folder in the project directory (C:\xampp\htdocs\bookhaven\Uploads) with write permissions (0755).

Open http://localhost/Book/index.php in a browser.


Dependencies:

Bootstrap 5.3 (loaded via CDN).
PHP 7.4 or higher (for PDO and file uploads).
MySQL for database storage.



Features

Home Page:
Responsive navigation bar with a drop-down menu for book categories.
Sliding banner showcasing six book-themed images using Bootstrap Carousel.
Contact form with client-side (JavaScript) and server-side (PHP) validation, storing data in the messages table.
Share button using the Web Share API or Twitter fallback.
Fully responsive layout using Bootstrap.


Registration Page:
Form for collecting user details (Name, Email, Address, Profile Image).
Client-side (JavaScript) and server-side (PHP) validation.
Image upload support (stored in Uploads folder, path saved in users table).
Responsive design with Bootstrap.


Category Pages:
Individual pages for Fiction, Non-Fiction, Sci-Fi, and Mystery with consistent navigation.
Basic content describing each category.


Database Integration:
MySQL database (bookhaven_db) with users and messages tables.
PHP with PDO for secure database interactions.



Running the Application

Locally: Open http://localhost/bookhaven/index.php in a browser.
Online: Access https://your-site-name.000webhostapp.com.
Click the "Register" link to access the Registration Page.
Click "Categories" dropdown to navigate to Fiction, Non-Fiction, Sci-Fi, or Mystery pages.
Click "Contact" link to scroll to the contact form on the Home Page.
Fill out the registration or contact forms and submit to test validation and database storage.

Testing
See test_cases.md for sample test cases and expected outputs, including database storage tests.
Security

Uses PDO with prepared statements to prevent SQL injection.
Validates and sanitizes form inputs on both client and server sides.
Restricts image uploads to JPEG, PNG, GIF (<2MB).
See security_implementations.md for additional security measures.

