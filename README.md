# Angel Multispeciality & Cancer Care Hospital: Website (Laravel + MySQL)

A hospital website and admin panel for Dr. Vinod Kumar Mudgal, Onco Surgeon, Gwalior.

## Setup
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Create the database (already done once): `CREATE DATABASE angelhospital;`
3. In this folder run:
   ```
   composer install
   php artisan migrate:fresh --seed
   php artisan serve
   ```
4. Open http://127.0.0.1:8000

> Note: XAMPP's bundled Apache uses PHP 8.0, which is too old for Laravel 13 (needs PHP 8.3+), so
> http://localhost/angelhospital/public will not work until XAMPP is upgraded. Use `php artisan serve`.

## Admin panel
- URL: `/admin/login`
- Email: `admin@angelhospital.in`, Password: `Admin@123` (**change before going live**)
- Manage appointment requests (status, notes, WhatsApp/call links, export to CSV), contact messages, and testimonials (approve patient-submitted ones).
- Manage website content: Health Articles (Markdown), Specialities, FAQs.
- **Site Settings**: phones, WhatsApp, email, address, timings, social links, years of experience. These override `config/hospital.php`.

## Customising
- Phones, address, timings, email, and social links: `config/hospital.php`
- Doctor photo: put a portrait at `public/images/doctor.jpg` and it is used automatically.
- Specialities, career timeline, FAQs: `database/seeders/DatabaseSeeder.php`
- Colours and styles: `public/css/style.css` (CSS variables at the top)

## Before going live
- Have the doctor **review the 7 health articles** (written as general awareness content) before publishing.
- Replace the 3 **demo testimonials** with real, consented patient feedback.
- Set the real hospital email (`HOSPITAL_EMAIL` in `.env`) and social links.
- Set `APP_ENV=production`, `APP_DEBUG=false` and change the admin password.
