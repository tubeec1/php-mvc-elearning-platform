**📘 PHP MVC E-Learning Platform**
A full-stack E-Learning platform built using a custom PHP MVC architecture with JWT authentication and role-based access control.

**🚀 Overview**
This project is a role-based learning management system (LMS) where users can register, log in, and access dashboards based on their roles (Student / Teacher).
The backend is built using a custom MVC structure in PHP, and the frontend uses HTML, CSS, and Vanilla JavaScript.

**🛠 Tech Stack**
Frontend
HTML
CSS (Bootstrap)
Vanilla JavaScript (Fetch API)

**Backend**
PHP (Custom MVC Architecture)
MySQL
RESTful API structure

**🔐 Security Features**
JWT Authentication
Password hashing using password_hash() and password_verify()
Protected API routes
Role-Based Access Control (RBAC)
Secure file upload handling
File type validation (JPG / PNG)

**👥 User Roles**
**Student**
Access student dashboard
**Teacher**
Access teacher dashboard
**admin**
Role-based content is dynamically rendered using JavaScript and validated in the backend.

**📂 Project Structure**
php-mvc-elearning-platform/
│
├── backend/
│   ├── app/
│   │   ├── controllers/
│   │   ├── models/
│   │   ├── core/
│   │
│   ├── public/
│   │   ├── storage/
│   │   ├── index.php
│   │
│   ├── config/
│
├── frontend/
│   ├── index.html
│   ├── login.html
│   ├── signup.html
│   ├── dashboard.html
│
├── README.md
└── .gitignore
✨ Features

User registration with profile image upload
Secure login system with JWT
Token verification endpoint (/api/user/me)
Dynamic dashboard loading
Role-based UI rendering
Secure image storage system
Clean MVC separation of concerns
**🗄 Database**
**Main table: users**
Fields:
id
full_name
email
password (hashed)
role
profile_image
created_at

**⚙ Installation & Setup**
Clone the repository:
git clone https://github.com/tubeec1/php-mvc-elearning-platform.git
Import the database into MySQL.
Configure your database credentials in:
backend/config/config.php
Run the project using XAMPP:
http://localhost/mvc/backend/public
**📌 Future Improvements**
Course creation module
Lesson management
Admin panel
Token refresh system
Deployment to VPS / Cloud hosting

👨‍💻 Author - Mohamed Suleyman Ibrahim
Developed as a full-stack learning project to practice:
Backend architecture
Authentication systems
Secure API development
Role-based authorization
