# Course Portal System

## Overview
Course Portal is a web-based application that allows users to register, log in, view available courses, and enroll in them. The system also provides an analytics dashboard to monitor user activity and course enrollments.

This project was developed as part of the Full Stack Web Development Internship Capstone Project.

---

## Features
- User Registration
- Secure Login Authentication
- Course Listing
- Course Enrollment
- Analytics Dashboard
- Database Integration

---

## Technologies Used
Frontend:
- HTML
- CSS

Backend:
- PHP

Database:
- MySQL

Development Tools:
- XAMPP
- InfinityFree Hosting
- GitHub

---

## Database Structure

### Users Table
| Column | Type |
|------|------|
| id | INT |
| name | VARCHAR |
| email | VARCHAR |
| password | VARCHAR |

### Courses Table
| Column | Type |
|------|------|
| id | INT |
| title | VARCHAR |
| description | TEXT |

### Enrollments Table
| Column | Type |
|------|------|
| id | INT |
| user_id | INT |
| course_id | INT |

---

## Installation (Local Setup)

1. Install XAMPP
2. Place project inside:

   C:\xampp\htdocs\course-portal

3. Start Apache and MySQL
4. Create database:

   course_portal

5. Import database tables
6. Run project:

   http://localhost/course-portal/register.php

---

## Live Project
https://courseportal.infinityfreeapp.com

---

## GitHub Repository
https://github.com/Raju1212r/course-portal

---

## Author
Raju Gardas

Full Stack Web Development Internship
