# CES Tracker - Community Extension Service Tracking System

A Laravel-based web application for tracking community service hours for students at St. Paul University Philippines (SPUP).

---

## 📋 System Overview

### Problem Statement
Currently, the Community Extension Services (CES) office at SPUP tracks student service hours manually using **index cards**. This process is:
- Time-consuming and prone to human error
- Difficult to verify and audit
- Lacks real-time progress tracking for students
- Creates bottlenecks during clearance periods

### Solution
The **CES Tracker** is a web-based system that digitizes the entire community service tracking process, providing:
- **Digital submission** of service records with photo/certificate proof
- **Automated verification workflow** for CES administrators
- **Real-time progress tracking** with visual dashboards
- **Automated clearance status** when students complete required hours

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────────────┐
│                         CES TRACKER SYSTEM                          │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│   ┌──────────────┐         ┌──────────────┐         ┌────────────┐ │
│   │   STUDENT    │         │    ADMIN     │         │  DATABASE  │ │
│   │   PORTAL     │         │   PORTAL     │         │  (SQLite)  │ │
│   │              │         │              │         │            │ │
│   │ • Dashboard  │         │ • Dashboard  │         │ • Users    │ │
│   │ • Log Service│ ──────► │ • Verify     │ ──────► │ • Records  │ │
│   │ • View Status│         │ • Reports    │         │ • Notifs   │ │
│   │ • Notifs     │ ◄────── │ • Students   │ ◄────── │            │ │
│   └──────────────┘         └──────────────┘         └────────────┘ │
│          │                        │                                 │
│          │    Laravel Framework   │                                 │
│          │  ┌─────────────────────┴───────────────────┐            │
│          │  │  • Eloquent ORM (Database)              │            │
│          │  │  • Blade Templates (Views)              │            │
│          └──│  • Middleware (Security)                │            │
│             │  • Controllers (Business Logic)         │            │
│             │  • Storage (File Uploads)               │            │
│             └─────────────────────────────────────────┘            │
│                                                                     │
└─────────────────────────────────────────────────────────────────────┘
```

---

## 👥 User Roles & Permissions

### A. Student (The Volunteer)
**Goal:** Track hours and submit evidence

| Permission | Description |
|------------|-------------|
| ✅ View own dashboard | See progress bar, verified hours |
| ✅ Submit service records | Log activity with proof image |
| ✅ View own service history | See all submitted records |
| ✅ Receive notifications | Get alerts on approval/rejection |
| ❌ Access admin pages | Blocked by middleware |
| ❌ View other students | Cannot see other users |

### B. Admin (CES Office)
**Goal:** Validate claims and generate reports

| Permission | Description |
|------------|-------------|
| ✅ View all pending records | See verification queue |
| ✅ Approve/Reject submissions | Process with one click |
| ✅ View all students | Access student list & details |
| ✅ Generate PDF reports | Export cleared students list |
| ✅ View service statistics | Dashboard analytics |
| ❌ Submit service records | Admins don't log hours |

---

## 🔄 System Flow (Data Life Cycle)

```
┌─────────────────────────────────────────────────────────────────────┐
│                    SERVICE RECORD LIFE CYCLE                        │
└─────────────────────────────────────────────────────────────────────┘

  STUDENT                           SYSTEM                        ADMIN
     │                                │                              │
     │  1. LOG SERVICE                │                              │
     │  ─────────────────────────►    │                              │
     │  • Activity name               │                              │
     │  • Date & hours                │                              │
     │  • Upload proof image          │                              │
     │                                │                              │
     │                     2. VALIDATION                             │
     │                     ───────────────                           │
     │                     • Max 12 hrs/day?                         │
     │                     • Valid date?                             │
     │                     • Image uploaded?                         │
     │                                │                              │
     │                     3. STORAGE                                │
     │                     ──────────                                │
     │                     • Status = "PENDING"                      │
     │                     • Image → /storage/proofs/                │
     │                                │                              │
     │                                │   4. NOTIFICATION            │
     │                                │   ─────────────────────►     │
     │                                │   "15 New Pending Records"   │
     │                                │                              │
     │                                │                   5. REVIEW  │
     │                                │                   ─────────  │
     │                                │                   • View student info
     │                                │                   • Preview proof image
     │                                │                              │
     │                                │        6. DECISION           │
     │                                │   ◄─────────────────────     │
     │                                │   [APPROVE] or [REJECT]      │
     │                                │                              │
     │         ┌──────────────────────┴──────────────────────┐       │
     │         │                                             │       │
     │    IF APPROVED                                  IF REJECTED   │
     │    ───────────                                  ───────────   │
     │    • Status = "VERIFIED"                   • Status = "REJECTED"
     │    • Add hours to total                    • Save rejection reason
     │    • Check if cleared                      • Notify student       │
     │    • Notify student                                          │
     │         │                                             │       │
     │         └──────────────────────┬──────────────────────┘       │
     │                                │                              │
     │   7. NOTIFICATION              │                              │
     │   ◄────────────────────────────│                              │
     │   "Your record was approved!"  │                              │
     │   or "Rejected: Image blurred" │                              │
     │                                │                              │
     │   8. DASHBOARD UPDATE          │                              │
     │   ──────────────────           │                              │
     │   • Progress bar updated       │                              │
     │   • "CLEARED" badge if done    │                              │
     │                                │                              │
```

---

## 🖥️ Dashboard Concepts (Role-Based Views)

### A. Student Dashboard

```
┌─────────────────────────────────────────────────────────────────────┐
│  🏠 CES Tracker                          👤 Juan Dela Cruz ▼        │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  Welcome, Juan Dela Cruz!                              [IN PROGRESS]│
│  BSIT - 3rd Year | 2024-00001                                      │
│                                                                     │
│  Community Service Progress                                         │
│  ┌─────────────────────────────────────────────────────────────┐   │
│  │████████████████████████░░░░░░░░░░░░░░░░░░░░░░░░│ 23/60 hrs │   │
│  └─────────────────────────────────────────────────────────────┘   │
│  ⏱️ 5 hours pending verification                                   │
│                                                                     │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐                   │
│  │ ✅ 3    │ │ ⏳ 2    │ │ ❌ 0    │ │ 🕐 23   │                   │
│  │Verified │ │Pending  │ │Rejected │ │ Hours   │                   │
│  └─────────┘ └─────────┘ └─────────┘ └─────────┘                   │
│                                                                     │
│  📋 My Service History                                    [5 Records]│
│  ┌─────────────────────────────────────────────────────────────────┐│
│  │ Date       │ Activity              │ Hours │ Status    │ Proof ││
│  ├────────────┼───────────────────────┼───────┼───────────┼───────┤│
│  │ Dec 21, 25 │ Tree Planting         │  8.0  │ ✅ Verified│  🖼️  ││
│  │ Dec 31, 25 │ Medical Mission       │  6.0  │ ✅ Verified│  🖼️  ││
│  │ Jan 10, 26 │ Computer Literacy     │  4.0  │ ⏳ Pending │  🖼️  ││
│  │ Jan 15, 26 │ Coastal Clean-up      │  5.0  │ ⏳ Pending │  🖼️  ││
│  └─────────────────────────────────────────────────────────────────┘│
│                                                                     │
│                                                    ┌───────────────┐│
│                                                    │     ➕        ││
│                                                    │  Log Service  ││
│                                                    └───────────────┘│
└─────────────────────────────────────────────────────────────────────┘
```

**Key Elements:**
- **Header**: Student name, course, student ID
- **Progress Bar**: Visual 0-60 hours with SPUP Green & Gold colors
- **Status Cards**: Quick stats (verified, pending, rejected, total hours)
- **Service History Table**: All submissions with status chips
- **Floating Action Button (FAB)**: "➕ Log New Service"

### B. Admin Dashboard

```
┌─────────────────────────────────────────────────────────────────────┐
│  🏠 CES Tracker    📋 Queue  👥 Students       👤 CES Admin ▼       │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  📊 CES Admin Dashboard                                             │
│  Community Extension Services Management                            │
│                                                                     │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌─────────────┐   │
│  │ ⚠️ 15      │ │ ✅ 8       │ │ 👥 156     │ │ 🏆 42      │   │
│  │ Pending    │ │ Today      │ │ Students   │ │ Cleared    │   │
│  │ Review     │ │ Verified   │ │ Total      │ │ Students   │   │
│  └─────────────┘ └─────────────┘ └─────────────┘ └─────────────┘   │
│                                                                     │
│  ┌─────────────────────────────────────┬───────────────────────────┐│
│  │ 📋 Pending Verification Queue       │ ⚡ Quick Actions          ││
│  │                                     │                           ││
│  │ Student         Activity     Hours  │ [📋 Verification Queue]   ││
│  │ ─────────────────────────────────── │ [👥 Manage Students  ]   ││
│  │ Juan Dela Cruz  Computer...   4.0   │ [📄 All Records      ]   ││
│  │ BSIT | 2024-00001    [Review]       │ [📊 Generate Reports ]   ││
│  │ ─────────────────────────────────── │                           ││
│  │ Maria Santos    Health Ed...  3.0   │                           ││
│  │ BSN | 2024-00002     [Review]       │                           ││
│  │ ─────────────────────────────────── │                           ││
│  └─────────────────────────────────────┴───────────────────────────┘│
└─────────────────────────────────────────────────────────────────────┘
```

### C. Verification Queue (Split-Screen View)

```
┌─────────────────────────────────────────────────────────────────────┐
│  📋 Verification Queue                        ◄ Back to Dashboard   │
├────────────────────────────────┬────────────────────────────────────┤
│                                │                                    │
│  👤 STUDENT INFORMATION        │  🖼️ PROOF / CERTIFICATE           │
│  ───────────────────────────── │  ──────────────────────────────── │
│                                │                                    │
│  Juan Dela Cruz                │  ┌────────────────────────────┐   │
│  ┌────────────────────────┐    │  │                            │   │
│  │ 2024-00001 │ BSIT │ 3rd│    │  │                            │   │
│  └────────────────────────┘    │  │    [CERTIFICATE IMAGE]     │   │
│                                │  │                            │   │
│  Current Progress:             │  │    Certificate of          │   │
│  ███████████░░░░░░ 23/60 hrs   │  │    Participation           │   │
│                                │  │                            │   │
│  ─────────────────────────     │  │    Tree Planting           │   │
│  📋 SERVICE DETAILS            │  │    Activity                │   │
│  ─────────────────────────     │  │                            │   │
│                                │  │                            │   │
│  Activity:  Computer Literacy  │  └────────────────────────────┘   │
│  Date:      January 10, 2026   │                                    │
│  Hours:     4.0 hours          │  📎 Click to view full size       │
│  Location:  SPUP Computer Lab  │                                    │
│  Submitted: Jan 10, 2026 3:45PM│                                    │
│                                │                                    │
├────────────────────────────────┴────────────────────────────────────┤
│                                                                     │
│        ┌─────────────────────┐    ┌─────────────────────┐          │
│        │   ✅ APPROVE        │    │   ❌ REJECT         │          │
│        └─────────────────────┘    └─────────────────────┘          │
│                                                                     │
└─────────────────────────────────────────────────────────────────────┘
```

---

## 📊 Database Schema

```
┌─────────────────────────────────────────────────────────────────────┐
│                          DATABASE SCHEMA                            │
└─────────────────────────────────────────────────────────────────────┘

┌─────────────────────┐       ┌─────────────────────────────┐
│       USERS         │       │      SERVICE_RECORDS        │
├─────────────────────┤       ├─────────────────────────────┤
│ id (PK)             │──┐    │ id (PK)                     │
│ name                │  │    │ user_id (FK) ───────────────┤
│ email (unique)      │  │    │ activity_name               │
│ password            │  │    │ description                 │
│ student_id (unique) │  │    │ service_date                │
│ course              │  │    │ hours_rendered              │
│ year_level          │  │    │ location                    │
│ role (enum)         │  │    │ proof_image                 │
│ required_hours (60) │  │    │ status (enum)               │
│ is_active           │  │    │   • pending                 │
│ created_at          │  │    │   • verified                │
│ updated_at          │  │    │   • rejected                │
│ deleted_at          │  │    │ rejection_reason            │
└─────────────────────┘  │    │ verified_by (FK) ───────────┤
         │               │    │ verified_at                 │
         │               │    │ created_at                  │
         │               │    │ updated_at                  │
         │               │    │ deleted_at                  │
         │               │    └─────────────────────────────┘
         │               │
         │    ┌──────────┘
         │    │
         ▼    ▼
┌─────────────────────┐
│    NOTIFICATIONS    │
├─────────────────────┤
│ id (PK)             │
│ user_id (FK)        │
│ title               │
│ message             │
│ type (enum)         │
│   • info            │
│   • success         │
│   • warning         │
│   • error           │
│ is_read             │
│ created_at          │
│ updated_at          │
└─────────────────────┘
```

**Relationships:**
- `User` has many `ServiceRecords` (one-to-many)
- `User` has many `Notifications` (one-to-many)
- `ServiceRecord` belongs to `User` (student)
- `ServiceRecord` belongs to `User` (verifier/admin)

---

## ✨ Features

### Student Dashboard
- View service hours progress with visual progress bar
- Submit new service records with proof (certificate/photo upload)
- Track status of submissions (Pending, Verified, Rejected)
- Receive notifications on record status changes

### Admin Dashboard (CES Office)
- Verification queue for pending service records
- Split-screen view: student details + proof preview
- One-click approve/reject with reason
- Student management and progress tracking
- Generate PDF reports for cleared students

---

## 🔒 Security Features

| Feature | Implementation | Purpose |
|---------|----------------|---------|
| **Middleware Protection** | `AdminMiddleware`, `StudentMiddleware` | Students cannot access admin pages |
| **Data Integrity** | Soft Deletes | Records archived if student deleted |
| **Input Validation** | Laravel Validation Rules | Prevents invalid data (max 12 hrs/day) |
| **CSRF Protection** | `@csrf` tokens | Prevents cross-site attacks |
| **Password Hashing** | Bcrypt | Secure password storage |
| **File Storage** | Laravel Storage | Proof images in protected directory |

---

## 🛠️ Technical Stack

| Component | Technology |
|-----------|------------|
| **Backend Framework** | Laravel 10.x |
| **Database** | SQLite (dev) / MySQL (prod) |
| **Frontend** | Blade Templates + Bootstrap 5 |
| **CSS Framework** | Bootstrap 5.3 |
| **Icons** | Bootstrap Icons |
| **PDF Generation** | DomPDF |
| **Authentication** | Laravel Auth |
| **File Storage** | Laravel Storage |

---

## Installation

### Requirements
- PHP 8.1+
- Composer
- MySQL 5.7+
- Node.js (for asset compilation, optional)

### Steps

1. **Clone or copy the project**
   ```bash
   cd ces-tracker
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Edit `.env` file:
   ```
   DB_DATABASE=ces_tracker
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Create database**
   ```sql
   CREATE DATABASE ces_tracker;
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Start the server**
   ```bash
   php artisan serve
   ```

9. **Access the application**
   - URL: http://localhost:8000
   - Admin Login: `admin@spup.edu.ph` / `password123`
   - Student Login: `juan.delacruz@spup.edu.ph` / `password123`

## System Flow

1. **Submission**: Student logs service hours with proof image
2. **Validation**: System prevents impossible entries (max 12 hrs/day)
3. **Storage**: Data saved as "Pending", images stored securely
4. **Review**: CES Admin reviews submission with proof preview
5. **Action**: 
   - If Approved → Hours added to student's total
   - If Rejected → Student notified with reason
6. **Clearance**: Student's clearance unlocked when target hours reached

## Security Features

- **Middleware Protection**: Students cannot access admin pages
- **Data Integrity**: Soft deletes preserve records if student is deleted
- **Input Validation**: Prevents invalid data entry
- **Secure File Storage**: Proof images stored in protected directory

## File Structure

```
ces-tracker/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   └── DashboardController.php
│   │   │   ├── Auth/
│   │   │   │   └── AuthController.php
│   │   │   └── Student/
│   │   │       └── DashboardController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── StudentMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── ServiceRecord.php
│   │   └── Notification.php
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── layouts/
│       └── student/
├── routes/
│   └── web.php
└── public/
```

## Default Accounts

| Role    | Email                         | Password    |
|---------|-------------------------------|-------------|
| Admin   | admin@spup.edu.ph             | password123 |
| Student | juan.delacruz@spup.edu.ph     | password123 |
| Student | maria.santos@spup.edu.ph      | password123 |
| Student | pedro.reyes@spup.edu.ph       | password123 |

## Prototype Script

> "Our prototype begins at the Student Dashboard. As you can see, the student is immediately greeted by their progress bar using the official SPUP Green and Gold colors.
>
> When they click 'Log Service,' they upload their proof. This request is instantly sent to the CES Admin Dashboard.
>
> On the Admin side, the CES officer does not need to search for the student. The system queues all 'Pending' requests. With one click of 'Verify,' the student's progress bar updates instantly. This replaces the manual signing of index cards."

## Why Laravel?

| Feature | Benefit |
|---------|---------|
| **Middleware Security** | Ensures students cannot access admin pages |
| **Data Integrity** | Cascading deletes archive records automatically |
| **Automated Math** | Database sums verified hours in real-time |
| **Eloquent ORM** | Clean, expressive database operations |
| **Blade Templates** | Secure, efficient templating system |
| **Built-in Validation** | Prevents invalid data entry |
| **File Storage** | Secure handling of uploaded proofs |

---

## 📱 Status Chips (Color-Coded)

| Status | Color | Icon | Meaning |
|--------|-------|------|---------|
| **Pending** | 🟡 Orange/Yellow | ⏳ | Waiting for CES approval |
| **Verified** | 🟢 Green | ✅ | Approved and counted toward total |
| **Rejected** | 🔴 Red | ❌ | Proof invalid, needs resubmission |

---

## 📝 Prototype Presentation Script

> "Our prototype begins at the **Student Dashboard**. As you can see, the student is immediately greeted by their **progress bar** using the official **SPUP Green and Gold colors**.
>
> The student can see their current standing: **23 out of 60 required hours** completed, with **5 hours pending verification**.
>
> When they click the **'Log Service'** button, they fill out a form with the activity name, date, hours, and **upload their proof** - this could be a certificate or a photo from the activity.
>
> The system **validates** the input - it won't allow more than 12 hours per day or dates in the future.
>
> Once submitted, the request is **instantly sent to the CES Admin Dashboard**.
>
> On the **Admin side**, the CES officer is greeted with a notification: **'15 New Pending Service Records'**.
>
> The officer doesn't need to search for the student. The system **queues all 'Pending' requests** in order.
>
> Using the **split-screen view**, the admin can see the student's information on the left and the **uploaded proof image** on the right.
>
> With one click of **'Approve'**, the student's progress bar updates **instantly**. If rejected, the admin provides a reason like **'Image is blurred'**, and the student is notified.
>
> At the end of the semester, the admin can **generate a PDF report** of all cleared students with one click.
>
> This system **replaces the manual signing of index cards** with a secure, auditable, digital workflow."

---

## License

MIT License

---

## Author

Built for **St. Paul University Philippines** - Community Extension Services

---

## 📞 Support

For issues or questions, contact the CES Office or IT Department.
