# MongoDB User Authentication System (PHP)

## Project Overview

This project is a web application integrated with **MongoDB Community Server** using **PHP and Composer**.
It implements a complete **Signup and Login system** and performs full **CRUD operations** on user data.

This project was developed as part of the MongoDB Integration Assignment.

---

## Features

* User Signup (Create)
* User Login (Authentication)
* Dashboard after successful login
* View all users
* Update user details
* Delete user account
* Duplicate email prevention
* Input validation (empty fields, password length)
* Session management
* MongoDB connection using Composer

---

## Technologies Used

* PHP
* MongoDB Community Server
* MongoDB PHP Library (mongodb/mongodb)
* Composer
* HTML
* Apache (XAMPP/WAMP)

---

## Project Structure

project-root/
│
|
|── signup.php
│── login.php
│── dashboard.php
│── users.php
│── edit.php
│── delete.php
│── logout.php
│
├── config/
│   └── db.php
│
├── composer.json
├── composer.lock
└── README.md

---

## Database Configuration

* MongoDB URL: `mongodb://127.0.0.1:27017`
* Database Name: **userDB**
* Collection Name: **users**

The database and collection will be created automatically when the first user registers.

---

## Setup Instructions

### 1. Clone the Repository

git clone https://github.com/220803-sowmya/i_mongoDB.git
cd i_mongodb

---

### 2. Install Dependencies

composer install

---

### 3. Start MongoDB Server

Make sure MongoDB is running:
mongod

---

### 4. Place Project in XAMPP

Copy the project folder into:
C:\xampp\htdocs\

Start:

* Apache
* MongoDB

---

### 5. Run the Application

Open browser:
http://localhost/YOUR_PROJECT_NAME/public/signup.php

---

## CRUD Operations Implemented

| Operation | Function                         |
| --------- | -------------------------------- |
| Create    | User Signup                      |
| Read      | Login verification and user list |
| Update    | Edit user details                |
| Delete    | Remove user account              |

---

## Validation & Error Handling

* Empty field validation
* Minimum password length check
* Duplicate email prevention
* Invalid login message
* Session protection for dashboard

---

## GitHub Submission Notes

Upload:

* public/
* config/
* composer.json
* composer.lock
* README.md

Do NOT upload:
vendor/

To install dependencies after cloning:
composer install

---

## Screenshots (Add for submission)

Add screenshots of:

1. Signup page
2. Login page
3. Dashboard
4. User list
5. MongoDB collection (Compass)

---

## Author

Name: YOUR_NAME
Course: B.Tech CSE
Assignment: MongoDB Integration with Web Project
