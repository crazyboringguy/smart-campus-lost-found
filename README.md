# Smart Campus Lost & Found System
VTU 5th-semester mini-project. PHP 8 + MySQL + Bootstrap 5, runs on XAMPP.

## Problem statement and objectives
Lost belongings are currently recovered through WhatsApp groups and notice boards. This project gives the campus one searchable, database-driven place to report, find and claim items, with admin verification.
Objectives: report lost/found items, search them, suggest matches automatically, and return items only after an administrator verifies the claim.

## Features
Registration/login (student, staff, admin) with role checks; lost/found reports with image upload; browse with search, filters and pagination; rule-based matching; claims with admin approve/reject and remarks; in-app notifications; user dashboard and profile; admin dashboard, users, reports, claims, categories and activity logs.

## Software requirements
XAMPP (Apache + PHP 8+ + MySQL/MariaDB), phpMyAdmin, a browser, VS Code. Internet is needed for the Bootstrap/Font Awesome CDN links.

## Setup
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the `smart-campus-lost-found` folder into `C:\xampp\htdocs\`.
3. Open phpMyAdmin, choose *Import*, select `database/database.sql` and run it.
4. If your MySQL has a password or the folder name differs, edit `config/database.php`.
5. Open `http://localhost/smart-campus-lost-found/install.php`, create the admin account, then **delete install.php**.
6. Open `http://localhost/smart-campus-lost-found/`.

## Accounts
Admin: created by you in step 5 (there is no public admin registration). Students and staff: use the Register page; no sample accounts are pre-loaded.

## Folder structure
`config/` DB connection · `includes/` header, footer, shared functions (security, matching) · `user/` user pages · `admin/` admin pages · `actions/` claim handlers · `assets/css/` styles · `uploads/items/` images · `database/` SQL.

## Database design
Tables: `users`, `categories`, `items` (type = lost/found), `claims`, `matches`, `notifications`, `admin_logs`. `items` links to `users` and `categories`; `claims` links to `items` and `users`; `matches` stores (lost item, found item, score) with a UNIQUE pair so a match is never duplicated.

## How the matching algorithm works
When an item is saved, it is compared with active items of the opposite type reported by other users. Score out of 100:
- Category same: 30 points
- Name and description keywords: up to 35 (shared words ÷ all distinct words)
- Location text similarity: up to 20 (`similar_text`)
- Date closeness: up to 15 (full marks the same day, zero at 14+ days apart)

A score of 40 or more is saved in `matches` and the lost-item owner gets one "Possible Match Found!" notification. A match never guarantees ownership; the owner must still submit a claim and an admin must approve it.

## Status flow
Item: active → claim_pending (claim submitted) → matched (claim approved) → returned (admin marks returned). A rejected claim returns the item to active if no other claim is pending. Admin can also set any status manually. Claim: pending → approved/rejected.

## Manual testing procedure
1. Register student A, log in, report a lost item → appears in My Reports.
2. Register student B, report a found item of the same category/location → appears in Browse.
3. Check A's My Reports and Notifications for the possible match.
4. A opens the found item and submits a claim → appears under Admin > Manage Claims.
5. Admin approves or rejects with remarks → A gets a notification and sees the feedback in My Claims.
6. Admin clicks Mark Item as Returned → item status becomes returned.
7. Open `/admin/dashboard.php` as a student → "Access denied".
8. Submit a form with empty fields or a .txt/oversized image → validation error is shown.

## Known limitations
Not yet tested on a live XAMPP setup by the author (no PHP in the build environment): expect small bugs and report them. Matching is simple text-based; no email notifications; no password reset; no sidebar layout (top navigation is used); an item's image is not editable after submission.

## Future enhancements
Email/SMS alerts, password reset, QR-tagged belongings, smarter text matching, report editing, mobile app.
