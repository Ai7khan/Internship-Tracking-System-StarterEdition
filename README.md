# Student Internship Tracking System

A full-stack web application built to manage the complete lifecycle of university student internships. This project demonstrates core web development concepts using **Vanilla PHP** and **MySQL** without relying on third-party frameworks, showcasing a strong understanding of HTTP requests, session management, and relational database design.

## 🚀 Features

The system implements Role-Based Access Control (RBAC) with four distinct user types:

### 1. Student
* **Profile Management:** Update personal details, GPA, and department info.
* **Application System:** Browse registered companies and apply for internships.
* **Status Tracking:** Track the status of applications (Pending, Approved, Rejected) in real-time.
* **Evaluation Viewing:** View detailed feedback and grades from supervisors via modal popups.

### 2. Company
* **Applicant Management:** View incoming student applications with academic details (GPA, Department).
* **Workflow Control:** Approve or Reject internship applications.
* **Statistics:** View quick stats on total vs. approved applications.

### 3. Supervisor
* **Internship Oversight:** Monitor assigned students and internship dates.
* **Grading System:** Submit evaluations with letter grades (A+ through F) and detailed comments.
* **Reporting:** Track whether students have submitted their final reports.

### 4. Administrator
* **Complete CRUD:** Full Create, Read, Update, Delete control over all Students, Companies, and Supervisors.
* **System Oversight:** Manage all internship records and modify evaluations if necessary.

---

## 🛠️ Tech Stack

* **Backend:** PHP (Native)
* **Database:** MySQL (Relational DB)
* **Database Access:** PDO (PHP Data Objects) with Prepared Statements for security
* **Frontend:** HTML5, CSS3 (Custom responsive design with Flexbox/Grid)
* **Scripting:** Vanilla JavaScript (AJAX for modals and dynamic content)

---

## ⚙️ Installation & Setup

1.  **Clone the repository** to your local server (e.g., `htdocs` in XAMPP or `www` in WAMP).
2.  **Import the Database:** Create a database named `internship_tracking_1` and import the schema provided in the accompanying text file.
3.  **Configuration:** Ensure `config.php` matches your database credentials:
    ```php
    $servername = "localhost";
    $username = "root";  // Default XAMPP username
    $password = "";      // Default XAMPP password
    $dbname = "internship_tracking_1";
    ```
4.  **Start the Server:** Open your browser and navigate to `http://localhost/your-project-folder/`.

---

## 🔑 Login Credentials

The system includes a pre-configured Administrator account. All other users can register via the registration page.

* **Admin Email:** `admin@org`
* **Admin Password:** `admin123`

---

## 💡 Key Technical Highlights

* **Security:** Used `PDO::prepare()` throughout the application to prevent SQL Injection attacks.
* **Responsive UI:** Implemented a custom CSS design system using CSS variables and media queries to support mobile and desktop views without Bootstrap.
* **Dynamic Data:** Utilized AJAX (`get_evaluation.php`) to fetch evaluation details asynchronously without refreshing the page.

---

### 📝 Note
This project was developed as a starter project to establish strong fundamentals in PHP and Relational Database Management. It prioritizes raw implementation logic over the use of frameworks to demonstrate understanding of core web principles.
