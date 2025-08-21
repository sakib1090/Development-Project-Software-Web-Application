Test Cases for BookHaven
Home Page (index.php)



Test Case
Description
Input
Expected Output
Status



TC1
Navigation Menu Display
Open index.php
Navbar with Home, Categories (dropdown), Register, Contact links
Pass


TC2
Dropdown Menu
Click "Categories"
Dropdown shows Fiction, Non-Fiction, Sci-Fi, Mystery
Pass


TC3
Sliding Banner
Open index.php
Carousel displays 6 images, auto-slides, and allows manual navigation
Pass


TC4
Responsive Layout
Resize browser to <768px
Navbar collapses, banner adjusts height
Pass


TC10
Custom Banner Images
Open index.php
Carousel displays 6 book-themed images from Unsplash with updated captions (e.g., "Library Treasures" for library image) and correct alt text
Pass


TC11
Category Links Functionality
Click each category (Fiction, Non-Fiction, Sci-Fi, Mystery)
Navigates to respective category page with correct content
Pass


TC12
Contact Form Display
Click "Contact" link
Scrolls to contact form section with Name, Email, Subject, Message fields
Pass


TC13
Contact Form Validation (Client-Side)
Submit empty contact form
Validation errors on all fields
Pass


TC14
Contact Form Valid Submission
Enter valid name, email, subject, and message (>10 chars)
Success alert, form resets, data saved to messages table
Pass


TC15
Contact Form Responsive
Resize browser to <768px
Contact form fields stack vertically
Pass


TC16
Share Button Functionality
Click "Share BookHaven" button
Opens native share dialog (if supported) or Twitter share window
Pass


TC17
Contact Form Invalid Submission
Submit with invalid email or short message
Error alert, no data saved to database
Pass


TC18
Contact Form Database Storage
Submit valid form and check bookhaven_db.messages
Entry appears with correct name, email, subject, message, timestamp
Pass


Registration Page (register.php)



Test Case
Description
Input
Expected Output
Status



TC5
Empty Form Submission
Submit empty form
Validation errors on all fields
Pass


TC6
Invalid Email
Enter "invalid-email"
"Please enter a valid email address"
Pass


TC7
Valid Form Submission
Enter valid name, email, address, and optional image
Success alert, form resets, data saved to users table
Pass


TC8
Invalid Image Type
Upload a .txt file
"Please upload a valid image file"
Pass


TC9
Responsive Form
Resize browser to <768px
Form fields stack vertically
Pass


TC19
Image Upload
Upload a valid image (JPEG, <2MB)
Image saved to Uploads folder, path stored in users table
Pass


TC20
Database Error Handling
Submit with duplicate email
Error alert indicating email already exists
Pass

