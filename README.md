# Attendance Management System - Homework
- Project Advanced Web Programming
## Work division (group of 5)

| Student | Group | Assigned files | Part implemented |
|---------|-------|----------------|------------------|
| Melissa Haciani | A3 | `database.sql`, `database.php` | Database schema setup and procedural `mysqli` connection |
| Mekimene Sara | A4 | `login.php`, `logout.php` | Login form interface and complete session destruction |
| Kara Ali Adem | A3 | `check_login.php` , `save_attendance.php` | User authentication, `password_verify()`,  `save_attendance.php`,session creation/regeneration and role-based redirection (Tutorial 4, Exercise 4) |
| Ibrir Abderraouf | A3 | `professor_session.php`, `professor.php` , `admin.php` | Session authentication and role-based access restriction for the professor's session page (Tutorial 4, Exercise 5) |
| Kermiche Wassim Abdelghani | A3 | `attendance_ajax.js` , `student.php` | jQuery AJAX asynchronous attendance update and server response (Tutorial 3, Exercise 7) |

## Tutorial 3 - Exercise 7: Question 1

**Use case: automatic saving of the attendance.**
When the professor ticks or unticks "Present" or "Participated" for a student,
jQuery sends the new state to `save_attendance.php` with `$.ajax` (POST). The
PHP script inserts or updates the row in `session_attendance` and answers with a
short message, which jQuery displays in `<div id="saveMessage">`.

**What it brings to the user (the professor):**
- no "Save" button and no page reload: the page and the scroll position stay as they are during the class;
- an immediate confirmation after each change, so the professor knows the attendance is really saved;
- no risk of losing the attendance by forgetting to submit a form;
- the saved state is shown again when the page is reopened.

## Setup (XAMPP or WAMP)

1. Start Apache and MySQL.
2. Copy the `WebProject` folder to `htdocs` (XAMPP) or `www` (WAMP).
3. In phpMyAdmin (SQL tab) import `database.sql` (it can be imported several times).
4. Open `http://localhost/WebProject/login.php`.

`database.php` tries MySQL port 3306, then port 3308 (WAMP). If the `root`
account has a password, write it in the two `mysqli_connect` calls.
`jquery.min.js` (jQuery 3.7.1) is included: no Internet connection is needed.

## Demo accounts (password: `password123`)

| Username | Role | Redirected to |
|---|---|---|
| `student1` | student | `student.php` |
| `professor1` | prof | `professor.php` |
| `admin1` | admin | `admin.php` |

