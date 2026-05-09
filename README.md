# 🎓 GPA Lab: BINUS GPA Calculator

A simple, web-based GPA calculator developed as part of my Lab Assistant training for the **"Programming for Business"** course. This application calculates academic results specifically following the BINUS University GPA calculation standards.

## 🛠️ Tech Stack
- **Backend Logic:** PHP
- **Database:** SQL (MySQL)
- **Frontend:** HTML5, Vanilla CSS, Vanilla JavaScript
- **Server:** Built-in PHP Development Server

---

## 🚀 Features

### 👤 User Roles

#### **Administrator**
- **User Statistics:** View a comprehensive list of all registered users.
- **Academic Monitoring:** Monitor individual user data, including their current GPA and the list of courses they have taken.
- **Course Management:** Add new courses to the global database catalog.

#### **User (Student)**
- **Enrollment Management:** Add or delete courses from your current semester calculation.
- **GPA Calculation:** Get real-time GPA results based on the credits and grades of enrolled courses.
- **Account Control:** Ability to delete your own account and data.

### 🔐 Authentication
- **Registration:** New users can create an account to start tracking their academic progress.
- **Login:** Secure access for both Students and Administrators.

---

## 🔑 Predefined Credentials
You can use the following accounts to test the application's features immediately:

### **Admin Account**
- **Email:** `admin`
- **Password:** `123`

### **Dummy User Account**
- **Email:** `dummy@gmail.com`
- **Password:** `gpagpagpa`

---

## ⚙️ Installation & Setup

**1. Database Initialization:**
* Open your local SQL management tool (like phpMyAdmin).
* Create a new database named: gpa_lab.
* Import the file create+insert.sql from the repository to generate tables and dummy data.

**2. Running the Application:**
* Open your terminal in the project directory.
* Start the PHP server:
```
php -S localhost:3000
```

**3. Accessing the Website:**
* Open your browser and go to:
```
http://localhost:3000
```