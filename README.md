# UniGear 🎓

### University Equipment Sharing Platform

UniGear is a web-based platform designed to help university students share and borrow educational equipment within their academic community.

Students can list equipment they own, explore available items, and request to borrow resources they need for their studies and projects.

The platform aims to encourage collaboration, resource sharing, and easier access to educational tools.

> **Project Status:** In Development 🚧

---

## ✨ Key Features

### 1. Public Equipment Browsing
- Browse listed equipment without creating an account.
- Search for specific items.
- Filter items by category and availability.
- View item information and owner details.

### 2. Student Authentication
- Student registration using a university email address.
- Registration restricted to the `nmu.edu.eg` email domain.
- Individual UniGear passwords.
- Secure password hashing and authentication.

### 3. Equipment Management
- Add new equipment listings.
- Upload item images.
- Organize equipment into categories.
- Manage personal listings.

### 4. Borrowing System
- Submit borrowing requests for available items.
- Track borrowing request statuses.
- Support request states:
  - Pending
  - Approved
  - Completed

### 5. Reviews & Ratings
- Submit ratings and reviews.
- Display received reviews.
- Calculate average ratings.

### 6. Student Dashboard
- View personal equipment listings.
- Monitor pending incoming requests.
- Track personal borrowing requests.
- Access review information.

---

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend Development |
| MySQL | Database Management |
| HTML5 | Page Structure |
| CSS3 | User Interface Styling |
| JavaScript | Frontend Interactions |
| XAMPP | Local Development Environment |
| Git & GitHub | Version Control |

---

## 📂 Project Structure

```text
UniGear/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│       └── items/
│
├── config/
│   └── database.php
│
├── includes/
│
├── auth/
│
├── items/
│
├── requests/
│
├── reviews/
│
├── dashboard/
│
└── README.md
```

---

## ⚙️ Installation & Setup

### Prerequisites

- XAMPP
- PHP
- MySQL
- Web Browser

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/UniGear.git
```

### 2. Move the Project

Move the project folder into your XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\UniGear
```

### 3. Create the Database

1. Start Apache and MySQL from XAMPP.
2. Open phpMyAdmin.
3. Create a database named:

```text
unigear_db
```

4. Import the project's SQL database file when available.

### 4. Configure Database Connection

Update the database configuration in:

```text
config/database.php
```

Use your local database credentials.

### 5. Run the Application

Open your browser and navigate to:

```text
http://localhost/UniGear/
```

---

## 🔐 Security Considerations

UniGear incorporates security practices such as:

- Password hashing.
- Session-based authentication.
- University email domain validation.
- Access restrictions for authenticated actions.
- Input validation.

Security testing and further improvements are part of the ongoing development process.

---

## 🎯 Project Objectives

- Encourage collaborative learning.
- Reduce unnecessary equipment purchases.
- Improve access to educational resources.
- Build a student-centered sharing community.
- Apply practical full-stack web development concepts.

---

## 🚧 Development Roadmap

- [x] Initial database and application setup.
- [x] Student authentication foundation.
- [x] Equipment listing functionality.
- [x] Equipment browsing and filtering.
- [x] Borrowing request foundation.
- [x] Dashboard foundation.
- [x] Reviews and ratings foundation.
- [ ] Complete feature testing.
- [ ] Improve validation and error handling.
- [ ] Further security enhancements.
- [ ] Final deployment.

---


## 📌 Current Status

UniGear is an ongoing project. Core functionality has been implemented, while additional development, testing, and improvements are still in progress.
