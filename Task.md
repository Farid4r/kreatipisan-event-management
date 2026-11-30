# TASK.md
# KREATIPISAN — EVENT MANAGEMENT & SCHEDULING SYSTEM

**Project:** Kreatipisan Event Management System  
**Document:** Technical Architecture & Development Execution Plan  
**Version:** 1.0  
**Status:** Development Specification  
**Backend:** Laravel 12  
**Frontend:** Blade + Tailwind CSS  
**Database:** MySQL  
**Authorization:** Spatie Laravel Permission

---

# 1. PROJECT DEVELOPMENT OVERVIEW

## 1.1 Project Identity

Kreatipisan merupakan brand Event Organizer dan layanan dokumentasi yang menjadi identitas utama aplikasi.

Aplikasi dikembangkan untuk mengelola operasional wedding event yang mencakup:

- Wedding Organizer.
- Photography.
- Videography.
- Wedding Content Creator.

Nama produk:

**Kreatipisan — Event Management & Scheduling System**

## 1.2 Development Objectives

AI Agent bertanggung jawab membangun aplikasi berdasarkan tiga dokumen utama:

1. PRD.md — Product Requirements Document.
2. STYLE_GUIDE.md — Visual Design System.
3. TASK.md — Technical Architecture and Development Tasks.

Ketiga dokumen tersebut saling melengkapi dan menjadi acuan pengembangan.

## 1.3 Development Principles

- Develop incrementally.
- Follow Laravel conventions.
- Use reusable components.
- Maintain clean code.
- Prioritize security.
- Follow the approved design system.
- Test each development phase.
- Avoid unnecessary dependencies.
- Do not implement incomplete mock functionality.
- Maintain database integrity.

---

# 2. TECHNOLOGY STACK

Seluruh pengembangan harus menggunakan teknologi berikut.

## 2.1 Backend

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Programming language |
| Laravel 12 | Backend framework |
| Eloquent ORM | Database interaction |
| Laravel Middleware | Request authorization |
| Laravel Form Request | Input validation |
| Laravel Policies | Resource authorization |
| Laravel Storage | File management |
| Laravel Notifications | Internal notifications |

## 2.2 Frontend

| Technology | Purpose |
|---|---|
| Blade | Server-side templating |
| Tailwind CSS | Primary styling framework |
| Alpine.js | Lightweight frontend interactions |
| Vite | Asset compilation |
| Lucide Icons | Icon library |
| JavaScript | Frontend behavior |

Frontend requirements:

- Use Blade templates.
- Use Tailwind CSS as the primary styling framework.
- Use Alpine.js only when interactive behavior is needed.
- Do not introduce React or Vue.
- Do not use Bootstrap.
- Do not use a second CSS framework.
- Use reusable Blade components.
- Follow STYLE_GUIDE.md.

## 2.3 Database

**MySQL 8.x**

Requirements:

- Relational database structure.
- Foreign key constraints.
- Indexed frequently queried fields.
- Unique constraints where necessary.
- Database migrations.
- Database seeders.
- Transaction handling for multi-table operations.

Database name:

`event_management_db`

## 2.4 Authentication and Authorization

| Package | Purpose |
|---|---|
| Laravel session authentication | User login and logout |
| Spatie Laravel Permission | RBAC |
| Laravel Policies | Resource-level authorization |

Use a Laravel-compatible authentication implementation with custom Blade views.

Do not store user roles in a manually maintained `role` column. Use Spatie's role and permission relationships.

## 2.5 Development Environment

Recommended tools:

- Visual Studio Code.
- Laragon or XAMPP.
- Composer.
- Node.js and npm.
- Git.
- GitHub.
- phpMyAdmin or MySQL client.

## 2.6 Deployment

The application must support deployment to a hosting environment compatible with Laravel 12 and MySQL.

Production requirements:

- PHP 8.2 or compatible newer version.
- MySQL 8.x or compatible version.
- Composer.
- Node.js for asset compilation during deployment.
- HTTPS.
- Production environment variables.
- Laravel storage configuration.
- Database backup capability.

---

# 3. SYSTEM ARCHITECTURE

## 3.1 Architecture Pattern

Use Laravel MVC architecture.

Responsibilities:

**Model**
- Database representation.
- Eloquent relationships.
- Attribute casting.
- Reusable query scopes.

**View**
- Blade templates.
- Tailwind styling.
- Reusable Blade components.

**Controller**
- Handle HTTP requests.
- Validate or delegate validation.
- Execute business workflows.
- Return views or redirects.

**Middleware**
- Authentication.
- Role and permission checks.

**Policy**
- Resource ownership.
- Record-level authorization.

**Form Request**
- Input validation.
- Authorization for specific requests where appropriate.

## 3.2 Request Flow

The standard application request flow:

1. User sends an HTTP request.
2. Laravel routes receive the request.
3. Authentication middleware validates the session.
4. Permission middleware checks access.
5. Form Request validates input.
6. Controller executes the business operation.
7. Model interacts with MySQL through Eloquent.
8. Controller returns a Blade view or redirect.
9. User receives success or error feedback.

## 3.3 Application Architecture Diagram

```mermaid
flowchart TD
    A[User Browser] --> B[Laravel Routes]
    B --> C[Authentication Middleware]
    C --> D[RBAC Middleware]
    D --> E[Controllers]
    E --> F[Form Requests]
    E --> G[Policies]
    E --> H[Models / Eloquent]
    H --> I[(MySQL Database)]
    E --> J[Laravel Storage]
    E --> K[Blade Views]
    K --> L[Tailwind CSS]
    K --> M[Alpine.js]
    L --> A
    M --> A
```

---

# 4. DATABASE ARCHITECTURE

## 4.1 Database Overview

Database name:

`event_management_db`

The application uses 12 application tables and 5 Spatie RBAC tables.

Total: 17 database tables.

## 4.2 Application Tables

| No. | Table | Description |
|---|---|---|
| 1 | users | User accounts |
| 2 | clients | Client profiles |
| 3 | services | Service catalog |
| 4 | events | Booking and event records |
| 5 | event_services | Event-service relationships |
| 6 | event_schedules | Event rundown |
| 7 | crew_profiles | Crew profiles |
| 8 | event_assignments | Crew assignments |
| 9 | tasks | Crew tasks |
| 10 | documentations | Event documentation |
| 11 | payment_records | Manual payment records |
| 12 | notifications | Laravel notifications |

## 4.3 RBAC Tables

Use Spatie Laravel Permission migrations.

Tables:

- roles
- permissions
- model_has_roles
- model_has_permissions
- role_has_permissions

Do not manually recreate the package tables.

## 4.4 Database Relationships

Required relationships:

- User hasOne Client.
- User hasOne CrewProfile.
- Client hasMany Events.
- Event belongsTo Client.
- Event belongsToMany Services.
- Event hasMany EventSchedules.
- Event hasMany EventAssignments.
- CrewProfile hasMany EventAssignments.
- EventAssignment hasMany Tasks.
- Event hasMany Documentations.
- Event hasMany PaymentRecords.
- User hasMany Notifications.

## 4.5 Database Migration Order

Create migrations in dependency order:

1. users modification.
2. Spatie RBAC migrations.
3. clients.
4. services.
5. events.
6. event_services.
7. event_schedules.
8. crew_profiles.
9. event_assignments.
10. tasks.
11. documentations.
12. payment_records.
13. notifications.

Ensure migration timestamps respect foreign key dependencies.

## 4.6 Database Rules

- All primary keys use BIGINT auto increment unless Laravel's default notifications migration specifies UUID.
- Foreign keys must reference valid records.
- User email must be unique.
- Client user_id must be unique.
- Crew user_id must be unique.
- Event-service combination must be unique.
- Event-crew assignment combination must be unique.
- Monetary values must use DECIMAL(12,2).
- Event dates must use DATE.
- Time fields must use TIME.
- Timestamp fields must use TIMESTAMP or DATETIME appropriately.

## 4.7 Important Data Integrity Rules

1. Do not permanently delete events with financial or operational history.
2. Prevent deleting services that are referenced by existing event services.
3. Prevent deleting crews that still have historical assignments.
4. Use transactions when creating events and associated services.
5. Use transactions when updating multiple related records.
6. Preserve historical service prices using event_services.agreed_price.
7. Prevent unauthorized modification of payment verification status.
8. Ensure documentation records reference valid events and users.

---

# 5. LARAVEL PROJECT STRUCTURE

Use a clean Laravel structure.

```text
kreatipisan-event-management/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Organizer/
│   │   │   ├── Crew/
│   │   │   ├── Client/
│   │   │   ├── Auth/
│   │   │   └── Controller.php
│   │   │
│   │   ├── Middleware/
│   │   └── Requests/
│   │       ├── Auth/
│   │       ├── Admin/
│   │       ├── Organizer/
│   │       ├── Crew/
│   │       └── Client/
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Client.php
│   │   ├── Service.php
│   │   ├── Event.php
│   │   ├── EventSchedule.php
│   │   ├── CrewProfile.php
│   │   ├── EventAssignment.php
│   │   ├── Task.php
│   │   ├── Documentation.php
│   │   └── PaymentRecord.php
│   │
│   ├── Policies/
│   │
│   └── Services/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── resources/
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   └── app.js
│   │
│   └── views/
│       ├── layouts/
│       ├── components/
│       ├── auth/
│       ├── public/
│       ├── admin/
│       ├── organizer/
│       ├── crew/
│       └── client/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── public/
│
├── storage/
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── PRD.md
├── STYLE_GUIDE.md
└── TASK.md
```

This is the recommended logical organization. Use standard Laravel files and directories where appropriate.

Do not create empty folders or unnecessary abstractions.

---

# 6. AUTHENTICATION AND RBAC IMPLEMENTATION

## 6.1 User Roles

Create four roles:

1. admin
2. organizer
3. crew
4. client

Use lowercase role identifiers.

## 6.2 Permission Groups

### User Management

- view users
- create users
- edit users
- delete users

### Role Management

- view roles
- create roles
- edit roles
- delete roles
- manage permissions

### Service Management

- view services
- create services
- edit services
- delete services

### Client Management

- view clients
- create clients
- edit clients
- delete clients

### Event Management

- view events
- create events
- edit events
- delete events
- confirm bookings
- reject bookings

### Scheduling

- view schedules
- create schedules
- edit schedules
- delete schedules

### Crew Management

- view crew
- create crew
- edit crew
- delete crew
- assign crew

### Task Management

- view tasks
- create tasks
- edit tasks
- delete tasks
- update own tasks

### Payment Management

- view payments
- create payments
- verify payments
- reject payments

### Documentation Management

- view documentations
- upload documentations
- delete documentations
- view own event documentations

### Reporting

- view reports
- export reports

## 6.3 Role Permission Assignment

**Admin**
- Full system administration.
- User management.
- Role and permission management.
- Service management.
- Global reports.

**Organizer**
- Client management.
- Booking management.
- Event management.
- Scheduling.
- Crew assignment.
- Task management.
- Payment management.
- Documentation management.
- Operational reporting.

**Crew**
- View own assignments.
- View assigned events.
- View assigned schedules.
- View own tasks.
- Update own tasks.
- Upload documentation for assigned events.

**Client**
- View available services.
- Create bookings.
- View own bookings.
- View own event details.
- View own schedules.
- View own payments.
- View own documentation.
- Manage own profile.

## 6.4 Security Requirements

- Use middleware for role and permission checks.
- Use Laravel Policies for record ownership.
- Never rely only on frontend visibility.
- Prevent client access to other clients' records.
- Prevent crew access to other crew assignments.
- Validate uploaded documentation ownership.
- Restrict sensitive payment operations.
- Protect administrative routes.

---

# 7. DEVELOPMENT PHASES

Development must follow the sequence below.

Each phase must be implemented, tested, and reviewed before moving to the next phase.

## PHASE 0 — PROJECT INITIALIZATION

### Objective

Prepare the Laravel development environment.

### Tasks

- [ ] Initialize Laravel 12 project.
- [ ] Configure .env.
- [ ] Create MySQL database.
- [ ] Verify database connection.
- [ ] Install and configure Tailwind CSS.
- [ ] Configure Vite.
- [ ] Install Alpine.js.
- [ ] Configure Lucide icons.
- [ ] Install Spatie Laravel Permission.
- [ ] Configure Git repository.
- [ ] Create initial project structure.
- [ ] Add PRD.md.
- [ ] Add STYLE_GUIDE.md.
- [ ] Add TASK.md.

### Acceptance Criteria

- Laravel application runs locally.
- Database connection works.
- Tailwind CSS builds successfully.
- Vite runs successfully.
- Required packages are installed.
- Git repository is initialized.

---

## PHASE 1 — DESIGN SYSTEM AND AUTHENTICATION

### Objective

Build the application's foundational interface and authentication.

### Tasks

- [ ] Implement the approved Dark Teal design tokens.
- [ ] Load Playfair Display and DM Sans.
- [ ] Create main Blade layout.
- [ ] Create sidebar component.
- [ ] Create top navigation component.
- [ ] Create reusable button components.
- [ ] Create reusable form components.
- [ ] Create reusable card components.
- [ ] Create reusable badge components.
- [ ] Create reusable modal components.
- [ ] Create authentication pages.
- [ ] Implement login.
- [ ] Implement logout.
- [ ] Implement client registration.
- [ ] Implement profile management.
- [ ] Implement authentication validation.
- [ ] Implement session security.

### Acceptance Criteria

- Authentication works.
- Public registration creates client accounts only.
- Passwords are hashed.
- Login and logout work correctly.
- Layout follows STYLE_GUIDE.md.
- Responsive behavior works.

---

## PHASE 2 — DATABASE AND RBAC

### Objective

Implement the complete database structure and role-based authorization.

### Tasks

- [ ] Create application migrations.
- [ ] Publish Spatie migrations.
- [ ] Configure User model.
- [ ] Create all application models.
- [ ] Define Eloquent relationships.
- [ ] Create role and permission seeder.
- [ ] Create admin seeder.
- [ ] Create service seeder.
- [ ] Assign default roles.
- [ ] Configure permission middleware.
- [ ] Configure authorization policies.
- [ ] Create role-based route groups.
- [ ] Create role-specific dashboard routing.
- [ ] Test access restrictions.

### Acceptance Criteria

- All required tables migrate successfully.
- Foreign key relationships work.
- Four roles exist.
- Permissions are correctly assigned.
- Unauthorized users cannot access protected routes.
- Role-specific dashboards are accessible.

---

## PHASE 3 — PUBLIC WEBSITE AND SERVICE CATALOG

### Objective

Build the public-facing Kreatipisan website and service discovery experience.

### Tasks

- [ ] Create public homepage.
- [ ] Add Kreatipisan branding.
- [ ] Create service listing page.
- [ ] Create service detail page.
- [ ] Display active services only.
- [ ] Create registration entry point.
- [ ] Create login entry point.
- [ ] Create booking call-to-action.
- [ ] Implement responsive navigation.
- [ ] Apply Dark Teal Modern design.

### Acceptance Criteria

- Public pages are accessible without login.
- Service catalog displays active services.
- Branding is consistent.
- CTA directs users to booking or authentication.
- Mobile navigation works.

---

## PHASE 4 — SERVICE AND CLIENT MANAGEMENT

### Objective

Implement service catalog management and client records.

### Tasks

**Service Management**

- [ ] Service listing.
- [ ] Create service.
- [ ] View service detail.
- [ ] Edit service.
- [ ] Delete or deactivate service.
- [ ] Search services.
- [ ] Filter active and inactive services.

**Client Management**

- [ ] Client listing.
- [ ] Create client.
- [ ] View client detail.
- [ ] Edit client.
- [ ] Delete client where permitted.
- [ ] Search clients.
- [ ] View client event history.

### Acceptance Criteria

- Service CRUD works.
- Client CRUD works.
- Validation is implemented.
- Unique constraints are enforced.
- Unauthorized access is blocked.

---

## PHASE 5 — ONLINE BOOKING AND EVENT MANAGEMENT

### Objective

Implement the complete client booking workflow.

### Tasks

**Client Booking**

- [ ] Create booking form.
- [ ] Select multiple services.
- [ ] Validate event information.
- [ ] Calculate selected service total.
- [ ] Save event and event_services records.
- [ ] Set initial status to pending.
- [ ] Display booking confirmation.
- [ ] Display booking history.
- [ ] Display booking detail.

**Organizer Booking Management**

- [ ] Display incoming bookings.
- [ ] View booking detail.
- [ ] Confirm booking.
- [ ] Reject booking.
- [ ] Record rejection reason.
- [ ] Record confirmed_by.
- [ ] Record confirmed_at.
- [ ] Notify client of status changes.

**Event Management**

- [ ] Create event.
- [ ] View event.
- [ ] Edit event.
- [ ] Delete eligible event.
- [ ] Update event status.
- [ ] Search events.
- [ ] Filter events.
- [ ] Display event details.

### Acceptance Criteria

- Client can create bookings.
- Booking starts with pending status.
- EO can confirm or reject bookings.
- Client can view booking status.
- Event-service relationships are stored correctly.
- Historical agreed prices remain unchanged.
- Invalid event status transitions are rejected.

---

## PHASE 6 — EVENT SCHEDULING AND RUNDOWN

### Objective

Implement event scheduling functionality.

### Tasks

- [ ] Create rundown.
- [ ] View rundown.
- [ ] Edit rundown.
- [ ] Delete rundown.
- [ ] Sort rundown by sequence.
- [ ] Validate time ranges.
- [ ] Display event timeline.
- [ ] Create calendar overview.
- [ ] Create event detail schedule.
- [ ] Allow authorized crew to view assigned schedules.
- [ ] Allow clients to view their confirmed event schedules.

### Acceptance Criteria

- Rundown CRUD works.
- Rundown order is correct.
- Invalid time ranges are rejected.
- Schedule visibility respects role authorization.
- Calendar displays valid events.

---

## PHASE 7 — CREW MANAGEMENT AND ASSIGNMENTS

### Objective

Implement crew profile and event assignment functionality.

### Tasks

**Crew Management**

- [ ] Create crew profile.
- [ ] View crew profile.
- [ ] Edit crew profile.
- [ ] Delete eligible crew profile.
- [ ] Search crew.
- [ ] Filter crew specialization.

**Crew Assignment**

- [ ] Assign crew to events.
- [ ] Select crew position.
- [ ] View event assignments.
- [ ] Update assignment status.
- [ ] Prevent duplicate assignments.
- [ ] Validate schedule conflicts.
- [ ] Display crew schedule.
- [ ] Notify crew about assignments.

### Acceptance Criteria

- Crew CRUD works.
- Crew assignment works.
- Duplicate assignments are prevented.
- Schedule conflicts are checked.
- Crew can see assigned events only.

---

## PHASE 8 — TASK MANAGEMENT

### Objective

Implement crew task management.

### Tasks

- [ ] Create tasks.
- [ ] View tasks.
- [ ] Edit tasks.
- [ ] Delete eligible tasks.
- [ ] Assign tasks through event assignments.
- [ ] Set deadlines.
- [ ] Update task status.
- [ ] Display task progress.
- [ ] Create crew task dashboard.
- [ ] Create organizer task monitoring.

### Acceptance Criteria

- Task CRUD works.
- Tasks belong to valid assignments.
- Crew can update only their tasks.
- EO can monitor task progress.
- Task status validation works.

---

## PHASE 9 — MANUAL PAYMENT MANAGEMENT

### Objective

Implement manual payment recording and verification.

### Tasks

- [ ] Create payment record.
- [ ] View payment history.
- [ ] Edit eligible payment records.
- [ ] Verify payment.
- [ ] Reject payment.
- [ ] Calculate verified payment total.
- [ ] Calculate remaining balance.
- [ ] Display payment status.
- [ ] Display client payment history.
- [ ] Restrict payment operations to authorized EO users.

### Acceptance Criteria

- EO can record payments.
- Payment verification works.
- Client can view own payment history.
- Unverified payments are excluded from verified totals.
- Remaining balance is calculated correctly.
- Payment values cannot be negative or zero.

Payment gateway integration is not included.

---

## PHASE 10 — DOCUMENTATION MANAGEMENT

### Objective

Implement secure documentation upload and client gallery.

### Tasks

- [ ] Upload photo documentation.
- [ ] Upload video documentation.
- [ ] Validate file type.
- [ ] Validate file size.
- [ ] Store files securely.
- [ ] Save file metadata.
- [ ] Display event documentation.
- [ ] Create client gallery.
- [ ] Implement secure file access.
- [ ] Prevent cross-client file access.
- [ ] Implement authorized deletion.

### Acceptance Criteria

- Crew can upload documentation for assigned events.
- EO can manage event documentation.
- Client can access only their own event gallery.
- Unauthorized file access is blocked.
- File upload validation works.

Use private storage for documentation files. Do not expose private documentation through an unrestricted public directory.

---

## PHASE 11 — DASHBOARD AND REPORTING

### Objective

Build role-specific dashboard experiences.

### Tasks

**Admin Dashboard**

- [ ] Total users.
- [ ] Total clients.
- [ ] Total events.
- [ ] Total services.
- [ ] Total crew.
- [ ] Event statistics.
- [ ] Recent activity.

**Organizer Dashboard**

- [ ] Pending bookings.
- [ ] Confirmed events.
- [ ] Upcoming events.
- [ ] Ongoing events.
- [ ] Task progress.
- [ ] Payment summary.
- [ ] Recent bookings.

**Crew Dashboard**

- [ ] Assigned events.
- [ ] Upcoming assignments.
- [ ] Pending tasks.
- [ ] In-progress tasks.
- [ ] Completed tasks.
- [ ] Today's rundown.

**Client Dashboard**

- [ ] Total bookings.
- [ ] Pending bookings.
- [ ] Confirmed events.
- [ ] Upcoming event.
- [ ] Payment summary.
- [ ] Latest documentation.

**Reports**

- [ ] Event report.
- [ ] Booking report.
- [ ] Payment report.
- [ ] Date filtering.
- [ ] Status filtering.

### Acceptance Criteria

- Dashboard data is dynamic.
- Each role sees only relevant information.
- Statistics match database records.
- Filters work correctly.
- No static placeholder statistics remain in production.

---

## PHASE 12 — NOTIFICATIONS

### Objective

Implement internal application notifications.

### Tasks

- [ ] Booking created notification.
- [ ] Booking confirmed notification.
- [ ] Booking rejected notification.
- [ ] Crew assignment notification.
- [ ] New task notification.
- [ ] Task status notification.
- [ ] Documentation uploaded notification.
- [ ] Payment verification notification.
- [ ] Notification listing.
- [ ] Mark as read.
- [ ] Mark all as read.

### Acceptance Criteria

- Notifications are generated for relevant actions.
- Notifications belong to the correct user.
- Users cannot access other users' private notifications.
- Read status is updated correctly.

---

## PHASE 13 — TESTING AND QUALITY ASSURANCE

### Objective

Verify the application's functionality, security, and reliability.

### Tasks

**Functional Testing**

- [ ] Authentication testing.
- [ ] Registration testing.
- [ ] CRUD testing.
- [ ] Booking workflow testing.
- [ ] Event management testing.
- [ ] Schedule testing.
- [ ] Crew assignment testing.
- [ ] Task testing.
- [ ] Payment testing.
- [ ] Documentation testing.
- [ ] Notification testing.

**Authorization Testing**

- [ ] Admin permissions.
- [ ] Organizer permissions.
- [ ] Crew permissions.
- [ ] Client permissions.
- [ ] Direct URL access testing.
- [ ] Client data isolation.
- [ ] Crew assignment isolation.
- [ ] Documentation access isolation.
- [ ] Payment authorization testing.

**UI Testing**

- [ ] Desktop layout.
- [ ] Tablet layout.
- [ ] Mobile layout.
- [ ] Form validation states.
- [ ] Empty states.
- [ ] Loading states.
- [ ] Error states.
- [ ] Responsive navigation.

**Technical Testing**

- [ ] Database constraints.
- [ ] Foreign key integrity.
- [ ] File upload validation.
- [ ] Storage permissions.
- [ ] Database transactions.
- [ ] Error handling.
- [ ] Application logs.

### Acceptance Criteria

- All critical user workflows pass.
- Unauthorized access attempts are blocked.
- CRUD operations work.
- No critical database integrity issues remain.
- Main interfaces work across supported screen sizes.
- Critical errors are resolved before deployment.

---

## PHASE 14 — DEPLOYMENT AND UAS PREPARATION

### Objective

Deploy the application and prepare all academic submission materials.

### Tasks

**Deployment**

- [ ] Prepare production environment.
- [ ] Configure production .env.
- [ ] Configure database.
- [ ] Install production dependencies.
- [ ] Build frontend assets.
- [ ] Run production migrations.
- [ ] Configure storage.
- [ ] Configure HTTPS.
- [ ] Test public URL.
- [ ] Test authentication in production.
- [ ] Test RBAC in production.
- [ ] Test file uploads in production.
- [ ] Verify production database.

**Demo Accounts**

Prepare four demo accounts:

- Admin.
- Event Organizer.
- Crew.
- Client.

Use safe demo credentials and change all initial passwords before public deployment.

**UAS Documentation**

- [ ] Application description.
- [ ] Feature descriptions.
- [ ] Use Case Diagram.
- [ ] ERD.
- [ ] Database structure.
- [ ] Screenshots.
- [ ] Hosting URL.
- [ ] Demo accounts.
- [ ] Installation instructions.
- [ ] Testing results.

**Submission**

- [ ] Prepare source code.
- [ ] Export SQL database.
- [ ] Verify source code archive.
- [ ] Verify SQL export.
- [ ] Verify demo accounts.
- [ ] Verify application URL.
- [ ] Follow lecturer's required file naming convention.

### Acceptance Criteria

- Application is accessible online.
- Production database works.
- Demo accounts are available.
- Source code is ready.
- SQL export is ready.
- Documentation is complete.
- All required UAS deliverables are prepared.

---

# 8. IMPLEMENTATION STANDARDS

## 8.1 Laravel Coding Standards

- Follow Laravel naming conventions.
- Use singular PascalCase model names.
- Use plural snake_case database table names.
- Use RESTful resource controllers where appropriate.
- Use Form Request for complex validation.
- Use Eloquent relationships.
- Use database transactions for multi-table operations.
- Use Policies for resource authorization.
- Avoid unnecessary business logic inside Blade views.
- Avoid oversized controllers.
- Keep methods focused on a single responsibility.

## 8.2 Naming Conventions

| Element | Convention | Example |
|---|---|---|
| Model | PascalCase singular | EventSchedule |
| Controller | PascalCase | EventController |
| Table | snake_case plural | event_schedules |
| Migration | snake_case | create_events_table |
| Route | kebab-case | event-schedules |
| Variable | camelCase | eventDate |
| Blade file | kebab-case | event-detail.blade.php |
| Component | kebab-case | x-ui.button |

## 8.3 Blade Components

Use reusable components for:

- Buttons.
- Inputs.
- Selects.
- Textareas.
- Cards.
- Modals.
- Tables.
- Badges.
- Alerts.
- Pagination.
- Dashboard statistics.
- Navigation.

Example:

```blade
<x-ui.button variant="primary">
    Create Event
</x-ui.button>
```

Components must follow STYLE_GUIDE.md.

## 8.4 Error Handling

- Display user-friendly validation errors.
- Avoid exposing stack traces in production.
- Log unexpected application errors.
- Provide feedback after successful operations.
- Handle missing records using appropriate HTTP responses.
- Handle unauthorized access using 403 responses.

## 8.5 File Management

- Store private documentation in non-public storage.
- Validate MIME type and file size.
- Use generated filenames.
- Avoid trusting original file names.
- Store relative paths in the database.
- Deliver private files through authorized controller actions or temporary signed URLs.
- Prevent direct unauthorized file access.

---

# 9. BUSINESS WORKFLOW IMPLEMENTATION RULES

## 9.1 Booking Lifecycle

```text
Client Registration
        |
        v
Service Selection
        |
        v
Booking Submission
        |
        v
Pending Confirmation
        |
        v
EO Review
        |
   +----+----+
   |         |
   v         v
Confirmed  Rejected
   |
   v
Event Planning
   |
   v
Schedule Creation
   |
   v
Crew Assignment
   |
   v
Task Execution
   |
   v
Documentation Upload
   |
   v
Client Gallery
   |
   v
Event Completion
```

## 9.2 Event Status Rules

Valid statuses:

- pending
- confirmed
- rejected
- in_progress
- completed
- cancelled

Important transition rules:

- pending can become confirmed or rejected.
- confirmed can become in_progress or cancelled.
- in_progress can become completed or cancelled.
- rejected and cancelled are terminal states unless an explicitly authorized administrative recovery workflow is implemented.
- completed events must not return to pending.

## 9.3 Payment Rules

- Payment records belong to an event.
- Payments are recorded manually.
- EO verifies or rejects payment records.
- Only verified payments contribute to paid totals.
- Remaining balance equals agreed event service total minus verified payments.
- Payment history must be preserved.
- Financial records must not be silently deleted.

## 9.4 Crew Scheduling Rules

Before assigning crew:

1. Retrieve the target crew profile.
2. Retrieve the event date and time.
3. Check the crew's existing assignments.
4. Check time overlap.
5. Reject conflicting assignments.
6. Save the assignment if no conflict exists.

The validation must happen on the backend.

---

# 10. TESTING STRATEGY

Use Laravel's testing framework and PHPUnit or Pest, depending on the project setup.

Required testing categories:

| Category | Test Coverage |
|---|---|
| Authentication | Login, logout, registration |
| Authorization | Role and permission access |
| CRUD | Create, read, update, delete |
| Booking | Client booking and EO approval |
| Scheduling | Rundown and event time validation |
| Assignment | Crew assignment and conflicts |
| Tasks | Task ownership and status |
| Payments | Manual recording and verification |
| Documentation | Upload and access control |
| Notifications | Notification generation and ownership |

Prioritize tests for authorization, data isolation, booking workflows, and financial records.

---

# 11. DEVELOPMENT EXECUTION RULES FOR AI AGENT

These rules are mandatory.

## 11.1 Documentation Priority

Use the following hierarchy:

1. PRD.md — Product requirements.
2. STYLE_GUIDE.md — Visual design requirements.
3. TASK.md — Technical architecture and development execution.

If an implementation decision conflicts with an approved product requirement, stop and report the conflict rather than silently changing the requirement.

## 11.2 Phase-Based Execution

The agent must:

1. Read all three documentation files.
2. Inspect the current project structure.
3. Identify the current development phase.
4. Execute only the tasks belonging to the current phase.
5. Validate implementation.
6. Run relevant tests.
7. Report completed and incomplete tasks.
8. Identify blockers.
9. Request approval before proceeding to the next major phase.

Do not implement the entire application in one uncontrolled operation.

## 11.3 Task Completion Reporting

After each phase, report:

**Completed**
- List completed tasks.

**Files Created or Modified**
- List relevant files.

**Database Changes**
- List migrations or schema changes.

**Testing**
- Describe tests performed and results.

**Remaining**
- List unfinished tasks.

**Issues**
- Report errors or blockers.

## 11.4 Change Management

- Do not silently change database architecture.
- Do not silently change the approved design system.
- Do not add unnecessary dependencies.
- Do not remove existing functionality without approval.
- Document important technical decisions.
- Preserve existing working features during modifications.

## 11.5 Quality Requirements

The agent must never claim a feature is complete without testing it.

Avoid:
- Placeholder functionality presented as completed features.
- Static dashboard data in production.
- Fake database operations.
- Incomplete authorization.
- Unprotected documentation files.
- Duplicate UI components.
- Unnecessary frontend frameworks.
- Unexplained database schema changes.

---

# 12. DEFINITION OF DONE

A development phase is considered complete only when:

1. Its required functionality is implemented.
2. Its database changes are valid.
3. Its authorization rules work.
4. Its interface follows STYLE_GUIDE.md.
5. Its responsive behavior has been checked.
6. Its relevant tests pass.
7. No critical error remains.
8. Documentation is updated if necessary.

The entire project is considered complete when all development phases have passed their acceptance criteria and the application is successfully deployed.

---

# 13. FINAL PROJECT DEFINITION

Kreatipisan Event Management & Scheduling System is a Laravel-based web application designed to manage wedding event operations and documentation services.

The system integrates online booking, service management, client management, event scheduling, rundown management, crew assignment, task management, manual payment recording, and secure documentation delivery.

The application uses:

- Laravel 12.
- PHP 8.2+.
- Blade.
- Tailwind CSS.
- Alpine.js.
- Vite.
- MySQL 8.x.
- Spatie Laravel Permission.
- Lucide Icons.

The interface follows the approved Dark Teal Modern design system.

Development must follow the phase-based execution strategy described in this document.

**End of TASK.md**
