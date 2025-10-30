KAMPUS_APP_UHNIGBS_NEW - Laravel 10 project (full structure)
===============================================================

This ZIP contains a full Laravel 10 project structure ready for Windows + XAMPP 3.3 + PHP 8.
Important: vendor/ is included as empty placeholder. You MUST run 'composer install' on the target machine (with internet)
to populate dependencies. If you want me to include a pre-populated vendor/, tell me — note the ZIP will be large.

Steps to run on target laptop (Windows + XAMPP 3.3):

1. Extract to: C:\xampp\htdocs\kampus_app_uhnigbs_new
2. Start XAMPP -> Apache and MySQL
3. Open Command Prompt and run:
   cd C:\xampp\htdocs\kampus_app_uhnigbs_new
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve

4. Open browser: http://127.0.0.1:8000

If you want the ZIP to include vendor/ (pre-populated), request it — it will be large.
