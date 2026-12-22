# CS Tickets & Tasks System

A centralized Customer Service Ticketing & Cross-Department Task Management system built with **Laravel** and **Filament v4/v5**, featuring real-time read-only integration with **Microsoft Dynamics AX (SQL Server View)** and automated **SLA tracking**.

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [System Architecture](#system-architecture)
- [Workflow Scenario](#workflow-scenario)
- [Task Lifecycle Matrix](#task-lifecycle-matrix)
- [Permissions Model: Visibility vs. Actionability](#permissions-model-visibility-vs-actionability)
- [Dynamics AX Integration](#dynamics-ax-integration)
- [Database Schema](#database-schema)
- [Installation & Setup](#installation--setup)
- [Roadmap](#roadmap)

---

## Overview

The system separates **client communication** from **internal inter-departmental execution**. Customer Service (CS) remains the single point of control responsible for opening tickets, routing tasks to internal departments (Finance, Legal, Engineering, etc.), reviewing replies, deciding next steps, and closing tickets.

---

## Key Features

- **Centralized CS Control:** CS agents manage the entire lifecycle of tickets and internal tasks.
- **Multi-Task & Activity Tracking:** Each ticket supports multiple parallel or sequential tasks (`1:N`) and a complete client communication timeline (`1:N` activities).
- **Dynamics AX ERP Integration:** Real-time project/unit selection directly from SQL Server View (`LY_NetContracted_Sales_ByCustomer`) with automatic client code and name population.
- **Automated SLA Management:** Configurable `task_sla_days` and `ticket_sla_days` per department category. Due dates are calculated using working days (`addWeekdays()`) and stored immutably at creation time.
- **Full Audit Trail:** Every department reply, transfer, return, and closure decision is logged in `task_replies` with attachments.
- **Smart Visibility & Actionability Control:** Departments retain read-only access to tasks they previously participated in without seeing unrelated departmental tasks.
- **Secure Attachments:** Attachments are served via authenticated routes rather than public storage links.
- **Filament v4/v5 Modern Architecture:** Clean separation of `Schemas` (`Form` / `Infolist`), `Tables`, and `RelationManagers`.

---

## System Architecture

```text
┌─────────────────────┐      ┌─────────────────────┐      ┌─────────────────────┐      ┌─────────────────────┐
│   ERP View (AX)     │ ───► │       Tickets       │ ───► │     Tasks (1:N)     │ ───► │  Task Replies (1:N) │
│ Projects / Units /  │      │ Main Request +      │      │ Dept. Assignments + │      │ Replies, Transfers, │
│ Client Details      │      │ Ticket SLA Due Date │      │ Task SLA Due Date   │      │ & Audit Trail       │
└─────────────────────┘      └──────────┬──────────┘      └─────────────────────┘      └─────────────────────┘
                                        │
                                        ▼
                             ┌─────────────────────┐
                             │  Activities (1:N)   │
                             │ Calls, Emails,      │
                             │ WhatsApp Timeline   │
                             └─────────────────────┘
```

---

## Workflow Scenario

Example: **Client Unit Cancellation Request**

1. **CS — Create Ticket (`Open`)**
   - Client contacts CS requesting a unit cancellation.
   - Agent selects `Project` → dependent `Unit` dropdown loads from AX View → `Client Code` and `Client Name` auto-fill (`readOnly` + `dehydrated`).
   - Agent selects `Type` (`Request`), `Department`, and `Category` (`Cancellation With refund`). System auto-calculates `sla_due_at`.
   - Agent logs the initial call/message in the `Activities` tab.

2. **CS — Create Task (`In Progress`)**
   - Inside the ticket (`TasksRelationManager`) or via `TaskResource`, CS creates a task assigned to **Finance** to review payments and calculate refund amounts.
   - `status` defaults to `in_progress`, and `due_date` is calculated from `task_sla_days`.
   - System dispatches a notification email to Finance (`email` + `cc_emails`) with a direct link to the task.

3. **Department — Submit Reply (`Pending CS Review`)**
   - Finance agent opens the task, submits their reply and uploads attachments (statement of account, etc.).
   - System records the entry in `task_replies` (`from_department_id = Finance`), changes `tasks.status` to `pending_cs_review`, and hides the reply button from Finance.

4. **CS — Review & Decision (Control Gate)**
   - Task appears in the CS navigation badge and `Pending CS Review` tab.
   - CS agent clicks **`CS Decision`** and chooses one of three actions:
     - **Transfer:** Assign to `next_department_id` (e.g., `Legal`) → status returns to `in_progress`, transfer logged in `task_replies`, new email sent.
     - **Return:** Send back to the same department for clarification → status returns to `in_progress` with CS notes.
     - **Close:** Mark task as `closed` and record `closed_at`.

5. **Completion & Ticket Closure**
   - After Legal responds and CS closes the task, CS contacts the client, logs a closing `Activity`, and updates the ticket status to `Solved` / `Closed`.

---

## Task Lifecycle Matrix

| Status | Current Owner | Allowed Action | Next State |
| :--- | :--- | :--- | :--- |
| `in_progress` | Assigned Department (`department_id`) | Department clicks `Submit Reply` + uploads files | `pending_cs_review` |
| `pending_cs_review` | Customer Service (CS) | CS clicks `CS Decision` (Close / Transfer / Return) | `closed` or `in_progress` |
| `closed` | Archived | Read-only for all authorized participants | Final State (`closed_at` set) |

---

## Permissions Model: Visibility vs. Actionability

To prevent tasks from disappearing from a department's view once transferred—while keeping unrelated tasks strictly private—the system enforces two separate rules:

1. **Visibility (`TaskResource::getEloquentQuery()`):**
   - **Admin / CS:** Full access to all tickets and tasks.
   - **Department Users:** Can view tasks where `tasks.department_id === user.department_id` **OR** where their department appears in `task_replies` (`from_department_id` or `next_department_id`).

2. **Actionability (UI Button Visibility):**
   - **`Submit Reply`:** Visible **only** when `task.department_id === auth()->user()->department_id` **AND** `task.status === 'in_progress'`.
   - **`CS Decision`:** Visible **only** to Admin/CS users while `task.status !== 'closed'`.

---

## Dynamics AX Integration

Read-only SQL Server connection (`erp_view`) targeting `LY_NetContracted_Sales_ByCustomer`:

- **Handling Cancelled/Duplicate Units:** Queries aggregate using `GROUP BY ITEMID, ORDERACCOUNT, NAME` with `SUM(CNT_VAL)` and order by `MAX(INVOICEDATE) DESC` to surface the active or most recent owner without duplicate entries.
- **Column Casing:** `project` is lowercase, while `DATAAREAID`, `ORDERACCOUNT`, `ITEMID`, `INVOICEDATE`, `CNT_VAL`, and `NAME` are uppercase.
- **Caching:** Project and unit dropdown lists are cached via `Cache::remember()` to minimize ERP load.

---

## Database Schema

| Table | Purpose |
| :--- | :--- |
| `tickets` | Core client request/complaint/inquiry records and `sla_due_at`. |
| `tasks` | Departmental assignments linked to tickets with `uuid` and `due_date`. |
| `task_replies` | Immutable timeline of replies, transfers, notes, and attachments. |
| `activities` | Client communication log (`Inbound`/`Outbound`, channel, outcome). |
| `departments` | Department details, routing `email`, `cc_emails`, and active flag. |
| `categories` | Ticket classification labels, colors, and icons. |
| `department_categories` | Pivot mapping departments to categories with `task_sla_days` & `ticket_sla_days`. |
| `channels`, `types`, `status`, `priorities` | Configurable lookup tables managed under `Settings` in Filament. |

---

## Installation & Setup

### 1. Clone the repository
```bash
git clone https://github.com/<your-username>/<your-repo>.git
cd <your-repo>
```

### 2. Install dependencies
```bash
composer install
npm install && npm run build
```

### 3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Configure your main database and the secondary read-only SQL Server connection (`erp_view`) in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cs_tickets
DB_USERNAME=root
DB_PASSWORD=

ERP_DB_HOST=your_sql_server_host
ERP_DB_PORT=1433
ERP_DB_DATABASE=your_ax_database
ERP_DB_USERNAME=readonly_user
ERP_DB_PASSWORD=secret
```

### 4. Run migrations & seeders
```bash
php artisan migrate
php artisan db:seed --class=TicketSystemSeeder
```

### 5. Create storage link & clear cache
```bash
php artisan storage:link
php artisan optimize:clear
```

### 6. Run the application
```bash
php artisan serve
```

---

## Roadmap

- [x] Core migrations, Eloquent models, and Excel-based `TicketSystemSeeder`
- [x] Filament v4/v5 Resources (`Tickets`, `Tasks`, `Departments`, Lookups)
- [x] Dynamics AX SQL Server View integration with dependent selects & caching
- [x] Ticket Infolist & authenticated attachment serving
- [X] Add `department_id` to `users` table & expose in `UserResource`
- [X] Enforce `getEloquentQuery()` scoping and `My Queue` / `History` tabs in `TaskResource`
- [X] Email notifications (`TaskNotificationService` + `TaskAssignedMail`) with direct `ViewTask` / Signed URL links
- [x] In-app database notifications for CS upon department replies