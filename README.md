
# Thiranex Blog Platform

A dynamic blog platform developed using PHP and MySQL, allowing users to create, manage, and interact with blog posts through comments.

## Project Overview

Thiranex Blog Platform is a web-based application where users can register, log in, publish blog posts, edit or delete their own posts, and interact with other users through comments.

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP (Apache and MySQL)

## Features

### User Authentication
- User registration
- User login and logout
- Password hashing
- Session-based authentication

### Blog Management
- Create blog posts
- View all blog posts
- Edit own blog posts
- Delete own blog posts

### Comment Management
- Add comments to blog posts
- Edit own comments
- Delete own comments
- Display comments with author names

### REST API
- Get blog posts
- Get comments
- User registration and login endpoints
- Post and comment management endpoints

## Project Structure

```text
thiranex_blog/
│
├── api/
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   ├── create_post.php
│   ├── update_post.php
│   ├── delete_post.php
│   ├── add_comment.php
│   ├── edit_comment.php
│   ├── delete_comment.php
│   ├── get_posts.php
│   └── get_comments.php
│
├── config/
│   └── db.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── register.php
├── login.php
├── index.php
├── dashboard.php
├── post.php
└── README.md
```

## Database Setup

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Create a database named `thiranex_blog`.
4. Import the project's database SQL file if available.
5. Configure database credentials in `config/db.php`.

## Installation and Execution

1. Place the project folder inside `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open the project in your browser:

   `http://localhost/thiranex_blog/`

4. Register a new account.
5. Log in and start creating blog posts.

## Security

- Password hashing for user accounts.
- Prepared SQL statements.
- Session-based authentication.
- User ownership checks for post and comment operations.
- HTML output escaping.

## Project Status

Core development and local functionality testing completed.

## Developed With


Create config/db.php using config/db.example.php.
Update the database credentials according to your local MySQL setup.
Import the database tables before running the project.

**Thiranex Blog Platform**  
PHP | MySQL | HTML | CSS | JavaScript
