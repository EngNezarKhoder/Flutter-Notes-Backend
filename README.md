# Notes App Backend (PHP + MySQL)

This is the backend API for the **Flutter Notes App**, built using **PHP**, **PDO**, and **MySQL**.  
The API handles user authentication, category management, and full CRUD operations for notes.

---

## 🚀 Features

- User Signup & Login (Authentication)
- Token-based request validation (checkAuthenticate)
- CRUD for Categories  
  - Add Category  
  - Edit Category  
  - Delete Category  
  - Get User Categories  
- CRUD for Notes  
  - Add Note  
  - Edit Note  
  - Delete Note  
  - Get Notes by Category  
- Image Upload Support  
- Secure PDO Database Connection  
- Cross-Origin Support (CORS)

---

## 📁 Folder Structure

backend/
│── connect.php
│── functions.php
│── upload.php
│── checkAuthenticate.php
│
├── auth/
│   ├── login.php
│   └── signup.php
│
├── categories/
│   ├── add.php
│   ├── edit.php
│   ├── delete.php
│   └── view.php
│
└── notes/
    ├── add.php
    ├── edit.php
    ├── delete.php
    └── view.php

## 🗄️ Database Structure

| Field         | Type      |
| ------------- | --------- |
| user_id       | INT PK AI |
| user_name     | VARCHAR   |
| user_email    | VARCHAR   |
| user_password | VARCHAR   |
| user_token    | VARCHAR   |

## categories

| Field         | Type      |
| ------------- | --------- |
| category_id   | INT PK AI |
| category_name | VARCHAR   |
| user_id       | INT FK    |

## notes

| Field        | Type      |
| ------------ | --------- |
| note_id      | INT PK AI |
| note_title   | VARCHAR   |
| note_content | TEXT      |
| note_image   | VARCHAR   |
| user_id      | INT FK    |
| category_id  | INT FK    |

## 🧑‍💻 Developed With

- PHP 8.x
- MySQL
- PDO
- Flutter (for mobile client)
