# EventFlow System Testing and Validation Report

## 1. Purpose

This document specifies the procedures used to verify the functionality, security, reliability, responsiveness, and database integration of the EventFlow event ticket management system.

Testing is performed in a local XAMPP environment using Apache, MySQL or MariaDB, PHP, and a modern web browser.

## 2. Testing Environment

| Component | Configuration |
|---|---|
| Server | XAMPP |
| Web Server | Apache |
| Database | MySQL or MariaDB |
| Database Name | `ticket_management` |
| Server-Side Language | PHP 8 or later |
| Browser | Modern desktop or mobile browser |
| Application URL | `http://localhost/event_ticket_project/public/index.php` |

## 3. Pre-Test Requirements

Before executing the test cases:

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Ensure the project is located inside `C:\xampp\htdocs\event_ticket_project`.
3. Confirm that database credentials in `config/database.php` are valid.
4. Open the application URL and confirm that the database tables are created automatically.
5. Clear or use a private browser session to avoid interference from existing login sessions.

## 4. Test Scope

The testing plan covers:

- Authentication and role management
- Event creation and modification
- Ticket reservation and capacity control
- Checkout and payment records
- Ticket ownership and download authorization
- Booking and payment timestamps
- Username editing and account deletion
- CSRF and route protection
- Countdown behavior
- Responsive interface behavior
- Database integrity
- PHP source-code syntax

## 5. Functional Test Cases

| Test ID | Test Area | Procedure | Expected Result | Status |
|---|---|---|---|---|
| TC-01 | Attendee Registration | Open the registration page and submit valid username, email, password, and attendee role values. | The account is stored securely and the user is redirected to the login page. | [ ] |
| TC-02 | Organizer Registration | Register a new account and select the Event Organizer role. | Organizer navigation and management controls become available after login. | [ ] |
| TC-03 | Required-Field Validation | Submit registration or login with missing required values. | Appropriate validation messages are displayed and processing stops. | [ ] |
| TC-04 | Email Validation | Enter an invalid email address during registration or ticket reservation. | The system rejects the invalid email and displays an error. | [ ] |
| TC-05 | Password Validation | Enter a password shorter than six characters. | Registration is rejected until a valid password is entered. | [ ] |
| TC-06 | Successful Login | Sign in with valid registered credentials. | Authentication succeeds and the session is created. | [ ] |
| TC-07 | Invalid Login | Sign in with an incorrect email or password. | Login fails and an appropriate error message is displayed. | [ ] |
| TC-08 | Logout | Sign in, then select Logout and confirm the prompt. | The active session is destroyed and the user is redirected. | [ ] |
| TC-09 | Event Creation | As an organizer, submit all required event details and a future date. | A new event is stored and appears on the event listing. | [ ] |
| TC-10 | Event Listing | Open the events page after creating one or more events. | Events are displayed with title, venue, date, price, and availability information. | [ ] |
| TC-11 | Event Details | Select View Event on an event card. | The detailed event page displays complete event information and countdown data. | [ ] |
| TC-12 | Event Editing | Edit an event owned by the signed-in organizer. | Valid changes are saved and reflected in the listing and details page. | [ ] |
| TC-13 | Event Deletion | Delete an event owned by the signed-in organizer. | The event is removed, subject to successful database constraints and confirmation. | [ ] |
| TC-14 | Event Ownership Authorization | Attempt to edit or delete an event owned by another organizer. | The system denies the operation and the event remains unchanged. | [ ] |
| TC-15 | Past Event Restriction | Attempt to purchase a ticket for an event whose date has passed. | Ticket purchase is blocked with an explanatory message. | [ ] |
| TC-16 | Ticket Reservation | Complete the ticket purchase form for an available event. | A reserved ticket is created with a unique ticket code. | [ ] |
| TC-17 | Seat Capacity | Reserve tickets until the event capacity is reached. | No additional reserved ticket is allowed once capacity is exhausted. | [ ] |
| TC-18 | Checkout | Open checkout for a reserved ticket and select a payment method. | A successful payment record is created and the ticket status changes to paid. | [ ] |
| TC-19 | Payment Record | Complete checkout and inspect the `payments` table. | A transaction reference, amount, method, and successful status are recorded. | [ ] |
| TC-20 | Ticket Status | Open My Tickets after successful checkout. | The ticket is shown as paid and confirmed. | [ ] |
| TC-21 | Ticket Code Copy | Select Copy Code on a paid ticket. | The ticket code is copied and visible confirmation feedback is displayed. | [ ] |
| TC-22 | Ticket Download | Select Download Ticket for a paid ticket owned by the signed-in user. | The browser downloads a text file containing the event and ticket details. | [ ] |
| TC-23 | Paid Ticket Download Security | Attempt to download an unpaid ticket or another user's paid ticket. | The system rejects the request and returns a not-found or unavailable response. | [ ] |
| TC-24 | Protected Routes | Sign out and attempt to access My Tickets or Checkout directly. | The application redirects the unauthenticated user to the login page. | [ ] |
| TC-25 | CSRF Validation | Submit a protected form without a valid session CSRF token. | The request is rejected as invalid or expired. | [ ] |
| TC-26 | Countdown Timer | Open an upcoming event and observe the countdown. | The countdown decreases automatically and stops when the event time is reached. | [ ] |
| TC-27 | Sticky Navigation | Scroll down an event or ticket page. | The navigation bar remains visible at the top of the viewport. | [ ] |
| TC-28 | Responsive Layout | Test the interface at desktop, tablet, and mobile widths. | Content remains accessible without unintended horizontal overflow. | [ ] |
| TC-29 | Administrator Dashboard | Sign in as `admin` and open the dashboard. | System-wide events, tickets, revenue, and payment records are displayed. | [ ] |
| TC-30 | Organizer Dashboard | Sign in as an organizer and open the dashboard. | Only the organizer's event and payment records are included. | [ ] |
| TC-31 | Username Editing | Select the username in the navigation, enter a unique valid name, and save. | The username is updated in the database and navigation, and a success message appears. | [ ] |
| TC-32 | Duplicate Username | Attempt to change a username to one already registered by another account. | The update is rejected and a duplicate-username error is displayed. | [ ] |
| TC-33 | Account Deletion | Open account settings and confirm Delete My Account. | The account and its associated ticket records are removed and the session is ended. | [ ] |
| TC-34 | Booking Timestamp | Reserve a ticket, then open My Tickets. | The page displays a formatted ticket booking date and time. | [ ] |
| TC-35 | Payment Timestamp | Complete checkout, then open My Tickets and the administrator dashboard. | The formatted successful payment date and time are displayed in both locations. | [ ] |

## 6. Database Validation

Open phpMyAdmin or another MySQL client and verify the following tables:

- `users`
- `events`
- `tickets`
- `payments`

The tester should verify:

- Foreign keys reference the intended parent records.
- Unique constraints are enforced for usernames, emails, ticket codes, and transaction references.
- Ticket status is changed to `paid` after successful checkout.
- Payment status is stored as `successful` after checkout.
- Deleted events do not leave inconsistent dependent records.
- `tickets.created_at` records the reservation date and time.
- `payments.paid_at` records the successful payment date and time.
- Account deletion removes the user's associated ticket records when that behavior is confirmed.

## 7. PHP Syntax Validation

Execute the following commands from the project root using XAMPP PHP:

```powershell
& "C:\xampp\php\php.exe" -l public\index.php
& "C:\xampp\php\php.exe" -l app\controllers\AuthController.php
& "C:\xampp\php\php.exe" -l app\controllers\EventController.php
& "C:\xampp\php\php.exe" -l app\controllers\TicketController.php
& "C:\xampp\php\php.exe" -l app\controllers\PaymentController.php
& "C:\xampp\php\php.exe" -l app\controllers\AccountController.php
& "C:\xampp\php\php.exe" -l app\models\User.php
& "C:\xampp\php\php.exe" -l app\models\Event.php
& "C:\xampp\php\php.exe" -l app\models\Ticket.php
& "C:\xampp\php\php.exe" -l app\models\Payment.php
& "C:\xampp\php\php.exe" -l config\database.php
```

**Acceptance criterion:** Each command must return `No syntax errors detected`.

## 8. Security Verification

The following checks are required:

| Security Area | Verification Procedure | Acceptance Criterion |
|---|---|---|
| Password Storage | Create an account and inspect `password_hash`. | Password is not stored as readable plain text. |
| SQL Injection | Enter SQL syntax in login and form fields. | The input is handled as data and does not alter queries. |
| CSRF | Submit a state-changing form without a valid token. | Request is rejected. |
| Session Protection | Access protected pages after logout. | User is redirected to login. |
| Event Authorization | Attempt cross-organizer event modification. | Operation is denied. |
| Ticket Authorization | Attempt cross-user ticket download. | Ticket is not disclosed or downloaded. |
| Account Authorization | Sign in, edit only the current session user's account, and confirm deletion. | Another user's account cannot be modified or deleted through direct requests. |
| Account Deletion | Confirm account deletion through the account settings page. | Associated ticket records are removed and the session is destroyed. |
| Output Safety | Enter HTML or script syntax in text fields. | The value is escaped and not executed as browser markup. |

## 9. Usability and Presentation Verification

| Verification Item | Acceptance Criterion |
|---|---|
| Navigation | Links are identifiable and remain accessible during scrolling. |
| Forms | Labels, required fields, and validation feedback are understandable. |
| Event Cards | Event details are clearly presented. |
| Ticket Cards | Status, code, and actions are clearly distinguishable. |
| Mobile View | Forms and tables do not extend beyond the viewport. |
| Browser Console | No JavaScript error prevents core functionality. |
| Application Feedback | Success and error messages are visible and understandable. |

## 10. Test Result Recording

| Test Area | Date Tested | Tester | Pass/Fail | Comments |
|---|---|---|---|---|
| Authentication |  |  |  |  |
| Role Authorization |  |  |  |  |
| Event Management |  |  |  |  |
| Ticket Reservation |  |  |  |  |
| Checkout and Payment |  |  |  |  |
| Ticket Download |  |  |  |  |
| Database Integrity |  |  |  |  |
| Responsive Interface |  |  |  |  |
| PHP Syntax |  |  |  |  |
| Security Controls |  |  |  |  |
| Account Management |  |  |  |  |
| Timestamp Display |  |  |  |  |

## 11. Acceptance Criteria

The EventFlow system may be considered ready for academic evaluation when:

- All critical functional test cases pass.
- Authentication and authorization restrictions operate correctly.
- Database relationships and constraints remain valid.
- Ticket ownership is enforced for downloads.
- No PHP syntax errors are present in tested files.
- Desktop and mobile layouts remain usable.
- Known simulated-payment and local-development limitations are documented.

## 12. Testing Limitations

The payment workflow validates application behavior but does not perform real money transfer. It is therefore not a substitute for testing an external payment gateway or certified payment provider. Testing also assumes a local XAMPP environment and valid MySQL credentials.
