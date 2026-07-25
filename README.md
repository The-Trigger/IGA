<<<<<<< HEAD
# IGA — Ikigugu Group Academy

PHP + MySQL LMS with the original HTML/CSS/JS interface preserved.

## Quick Start (Laragon)

1. Start **Apache** + **MySQL**
2. Import DB: open [http://localhost/IGA/install.php](http://localhost/IGA/install.php)  
   or run:
   ```bat
   mysql -u root < database\schema.sql
   mysql -u root < database\seed.sql
   ```
3. Open [http://localhost/IGA](http://localhost/IGA)

**Database:** `ikigugu-IGA` (`config/database.php`)

## Demo accounts (password: `password123`)

| Role | Email |
|------|-------|
| Student | aline@iga.academy |
| Instructor | sarah@iga.academy |
| Admin | admin@iga.academy |

## Data from MySQL

All portal and public UI lists/stats load from the database, including:

- Users, roles, profiles, XP / badges / streaks
- Categories, courses, chapters, lessons, enrollments, progress
- Assignments, submissions, quizzes, attempts, certificates
- Cart, checkout, plans, subscriptions, payments, invoices, coupons, gift cards, affiliates
- Community: announcements, events, study groups, polls, chat
- Forums, messaging, favorites, bookmarks, downloads
- Reviews, live sessions, AI usage logs
- Security: sessions, devices, login history
- Admin: moderation, audit logs, email templates, settings, storage/backups

CSS/classes under `assets/css/` are unchanged.
=======
# IGA
>>>>>>> 6d91d725589e64e1365b678e14ee8a8df26b761d
