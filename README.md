## Watch Demo video [![Watch the demo](./video-demo/video-thumbnail.png)](https://drive.google.com/file/d/13KkQbniJzfajPCSRGP7HmklMHSVe8jb1/view?usp=drive_link)

# EventFlow: A Web-Based Event Ticket Management System

**EventFlow** is a web application developed to support event discovery, event administration, ticket reservation, payment processing simulation, and secure ticket download management. The system is implemented using PHP and MySQL and follows a structured, modular architecture.

This project was designed as an academic system that demonstrates practical application of web development concepts, database relationships, role-based access control, prepared SQL statements, session management, and responsive user interface design.

## Table of Contents

1. [Project Overview](#project-overview)
2. [System Objectives](#system-objectives)
3. [Features](#features)
4. [System Architecture](#system-architecture)
5. [Technologies Used](#technologies-used)
6. [User Roles](#user-roles)
7. [Database Configuration](#database-configuration)
8. [Installation and Configuration](#installation-and-configuration)
9. [Running the Application](#running-the-application)
10. [Default Administrator Account](#default-administrator-account)
11. [Project Structure](#project-structure)
12. [Testing](#testing)
13. [Security Considerations](#security-considerations)
14. [Limitations](#limitations)
15. [Future Enhancements](#future-enhancements)

## Project Overview

EventFlow provides a centralized platform for users to discover events, register as attendees or organizers, purchase tickets, and track ticket status. Organizers can create and manage events, while administrators can monitor events and transactions through a dashboard.

The application uses a dynamic PHP back end, PDO database access, and server-side validation. It uses separate model, controller, helper, and view components to improve maintainability and organize application behavior.

## System Objectives

The principal objectives of the project are:

- To provide a simple and accessible event discovery interface.
- To automate event creation and event information management.
- To support ticket reservation and capacity tracking.
- To provide a checkout workflow and payment record generation.
- To restrict paid ticket downloads to the authenticated ticket owner.
- To provide organizers and administrators with summarized event and payment information.
- To demonstrate secure and structured database-driven web development.

## Features

### Authentication and User Management

- User registration
- User login and logout
- Attendee, organizer, and administrator roles
- Password hashing using the PHP password API
- Session-based authentication
- CSRF token validation for protected forms
- Username editing and duplicate-name validation
- Permanent account deletion with associated ticket removal

### Event Management

- Event listing and detailed event pages
- Event creation by organizers
- Event editing and deletion by authorized owners
- Venue, date, capacity, and price information
- Live countdown for upcoming events
- Automatic prevention of purchases after an event starts

### Ticket and Payment Management

- Ticket reservation
- Available-seat calculation
- Unique ticket code generation
- Checkout workflow
- Payment record generation
- Reserved, paid, cancelled, and refunded ticket states
- Ticket booking timestamps
- Payment timestamps in ticket history and the administrator dashboard
- Owner-specific ticket history
- Downloadable text ticket file for confirmed paid tickets
- Ticket status timeline

### Dashboard and Reporting

- Organizer event statistics
- Ticket and paid-ticket totals
- Revenue totals
- Payment transaction listing
- Administrative access to system-wide event and payment information

### Interface and Responsiveness

- Purple and green application theme
- Responsive desktop, tablet, and mobile layouts
- Sticky navigation bar
- Card-based event presentation
- Form validation and feedback messages
- Horizontal-overflow protection for smaller screens

## System Architecture

EventFlow follows a modular MVC-inspired architecture:

- **Models** interact with the MySQL database and contain domain operations.
- **Controllers** process HTTP requests, validate input, enforce authorization, and prepare view data.
- **Views** contain the presentation templates rendered to the browser.
- **Helpers** provide shared functions for validation, routing, sessions, and output escaping.
- **Router**: `public/index.php` directs route parameters to the appropriate controller action.

This separation reduces coupling, improves readability, and makes the system easier to maintain and extend.

## Technologies Used

| Category | Technology |
|---|---|
| Operating Environment | Microsoft Windows |
| Local Server | XAMPP |
| Web Server | Apache |
| Programming Language | PHP 8 or later |
| Database | MySQL or MariaDB |
| Database Interface | PDO |
| Front-End Markup | HTML5 |
| Styling | CSS3 |
| Client-Side Behavior | JavaScript |
| Session Storage | PHP sessions |

## User Roles

| Role | Authorized Functions |
|---|---|
| Attendee | Discover events, reserve tickets, complete checkout, view owned tickets, and download paid tickets |
| Organizer | Perform attendee functions and create, edit, delete, and monitor owned events |
| Administrator | Access the dashboard and view system-wide event and payment records |

Administrative and organizer-specific operations are protected on the server, not only through the interface.

## Database Configuration

The database is initialized automatically when the application loads. The default database name is `ticket_management`.

The application creates the following tables:

- `users`
- `events`
- `tickets`
- `payments`

Database settings may be configured through environment variables or by modifying `config/database.php`.

| Setting | Environment Variable | Default |
|---|---|---|
| Host | `DB_HOST` | `127.0.0.1` |
| Database | `DB_NAME` | `ticket_management` |
| Username | `DB_USER` | `root` |
| Password | `DB_PASS` | Empty |

## Installation and Configuration

### 1. Install Required Software

Install XAMPP and ensure that Apache and MySQL are available.

### 2. Place the Project

Copy or clone the project into the XAMPP web directory:

```text
C:\xampp\htdocs\event_ticket_project
```

### 3. Start XAMPP Services

Start **Apache** and **MySQL** using the XAMPP Control Panel.

### 4. Confirm Database Access

The application will create the database and required tables automatically if the configured MySQL user has sufficient privileges.

### 5. Open the Application

Navigate to:

```text
http://localhost/event_ticket_project/public/index.php
```

## Running the Application

1. Register an attendee or organizer account.
2. Sign in using the registered credentials.
3. Browse events from the event listing page.
4. Open an event and complete ticket purchase.
5. Submit the checkout form to generate a payment record.
6. Open **My Tickets** to view booking and payment times, ticket status, and download a confirmed ticket.
7. Select the username in the navigation to edit the username or delete the account.

## Default Administrator Account

The application creates a default administrator account during initial database setup:

- **Email:** `admin@eventhub.local`
- **Password:** `admin123`

> The default administrator credentials should be changed before deploying the system outside a development environment.

## Project Structure

```text
app/
├── controllers/  Request handling and authorization
├── helpers/      Shared functions and validation
├── models/       Database operations
└── views/        Server-rendered user interfaces
config/
├── app.php       Application bootstrap and session setup
└── database.php  Database connection and table initialization
public/
├── index.php     Front controller and route dispatcher
└── assets/
    ├── css/      Application styles
    ├── js/       Client-side behavior
    ├── images/   Project images
    └── uploads/  Upload destination
tests/
└── test.md       Manual test cases and verification checklist
```

## Testing

Manual test procedures are documented in [`tests/test.md`](tests/test.md). The test checklist covers:

- Registration and login
- Role-based authorization
- Event CRUD operations
- Ticket reservation and capacity
- Checkout and payment state
- Booking and payment timestamps
- Username editing and account deletion
- Ticket ownership and download security
- CSRF protection
- Responsive layout
- Sticky navigation
- Database table verification

### Syntax Validation

PHP files may be checked using XAMPP's PHP executable. For example:

```powershell
& "C:\xampp\php\php.exe" -l public\index.php
& "C:\xampp\php\php.exe" -l app\controllers\TicketController.php
& "C:\xampp\php\php.exe" -l app\models\Payment.php
```

## Security Considerations

The current implementation includes the following security measures:

- Password hashing with `password_hash()` and verification with `password_verify()`
- Prepared SQL statements through PDO
- Server-side input and form validation
- CSRF tokens on state-changing forms
- Session-based authentication
- Organizer ownership checks for event modifications
- Paid-ticket ownership verification for ticket downloads
- HTML output escaping using `htmlspecialchars()`

For public deployment, the following additional measures are recommended:

- Change all default credentials.
- Configure HTTPS and secure cookies.
- Set PHP display errors to `Off`.
- Configure appropriate Apache security headers.
- Add rate limiting for authentication requests.
- Restrict database access to a dedicated application account.
- Use an external payment gateway for real payment processing.

## Limitations

- Payment processing is simulated and does not communicate with an external payment provider.
- The application does not provide password recovery by email.
- User and ticket records are stored in a local database.
- The downloadable ticket is currently a text file rather than a PDF.
- The system is designed primarily for an XAMPP local development environment.

## Future Enhancements

Potential improvements include:

- Integration with a real payment gateway
- QR code or PDF ticket generation
- Advanced event search and filtering
- Event image uploads
- Email notifications
- Password recovery and account verification
- Audit logs and transaction reporting
- REST API integration
- Automated PHPUnit test coverage
- Deployment using a production-ready web server

## Project Summary

EventFlow demonstrates an academic implementation of a complete event ticket management workflow. It combines authenticated user roles, relational database structures, server-side application logic, ticket ownership controls, responsive presentation, and organized MVC-inspired development practices.
