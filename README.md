# QuickLoan – Online Loan Application System

## Project Overview

QuickLoan is a cloud-based web application developed to simplify the loan application process. It enables users to apply for different loan categories through an easy-to-use web interface. The application is built using **HTML, CSS, JavaScript** for the frontend, **PHP** for backend processing, **AWS RDS MySQL** as the database, and **Nginx** as the web server.

The system validates user information, securely stores loan application details in AWS RDS, and provides a responsive user experience.

---

## Tech Stack

### Frontend
- HTML
- CSS
- JavaScript

### Backend
- PHP

### Database
- AWS RDS (MySQL)

### Web Server
- Nginx

### Cloud Platform
- Amazon Web Services (AWS)

---

## Features

- User-friendly loan application form
- Supports multiple loan categories
- Client-side and server-side validation
- Secure data storage using AWS RDS MySQL
- Responsive web interface
- Cloud-hosted relational database

---

## Project Architecture

```
                 User
                   │
                   ▼
      HTML / CSS / JavaScript
                   │
             HTTP Request
                   ▼
              Nginx Server
                   │
                   ▼
             PHP Application
                   │
        Business Logic & Validation
                   │
                   ▼
          AWS RDS (MySQL Database)
                   │
                   ▼
           Store / Retrieve Data
```

---

## Application Workflow

```
User fills Loan Application Form
              │
              ▼
Frontend Validation (JavaScript)
              │
              ▼
Submit Request
              │
              ▼
PHP Backend
              │
              ▼
Validate User Input
              │
              ▼
AWS RDS MySQL
              │
              ▼
Store Loan Details
              │
              ▼
Return Success Response
```

---

## Database

AWS RDS MySQL is used as the backend database to store:

- Applicant Details
- Loan Type
- Loan Amount
- Contact Information
- Application Records

---

## Why AWS RDS?

- Managed MySQL database
- Automated backups
- Easy scalability
- High availability
- Reduced maintenance effort
- Secure database management

---

## Why Nginx?

- Lightweight web server
- High-performance request handling
- Efficient static content serving
- Acts as the web server for the PHP application

---

## Project Flow

1. User opens the loan application page.
2. User enters personal and loan details.
3. Frontend validates required fields.
4. Request is sent to the PHP backend.
5. PHP processes and validates the request.
6. Application details are stored in AWS RDS MySQL.
7. Success or error response is displayed to the user.

---

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- AWS RDS
- Nginx

---

## Future Enhancements

- User Login & Registration
- Loan Status Tracking
- Email Notifications
- Document Upload
- Admin Dashboard
- HTTPS Configuration
- Role-Based Access Control

---

## Learning Outcomes

- Cloud database integration using AWS RDS
- Backend development using PHP
- Frontend and backend communication
- Form validation and secure data handling
- Working with Nginx web server
- Responsive web application development

---


Cloud Engineer | DevOps Enthusiast

GitHub: https://github.com/ChachareVishakha
