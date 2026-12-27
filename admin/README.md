# CarePoint Hospital Admin Module - AIUB Web Technologies Final Project

এই package-টি Hospital Admin Module-এর PHP + MySQL **local development implementation**। এখানে MVC বা আলাদা folder নেই; সব ফাইল **একটাই folder-এ** (flat structure) রাখা হয়েছে, group-এর বাকি module-গুলোর মতো।

## 1. ফাইল structure (সব একই folder-এ)

| ফাইল | কাজ |
|---|---|
| `config.php` | Database settings, connection, session, ছোট helper function (সব page এটা require করে) |
| `database.sql` | `carepoint_hospital` database এবং `users`, `departments` table |
| `setup.php` | প্রথম Admin account তৈরি। Database/table/Admin ঠিক না থাকলে অন্য page এখানে পাঠায় |
| `login.php` | Admin login form |
| `index.php` | Dashboard |
| `staff.php` | Staff Management (Doctor/Receptionist add, edit, list) |
| `departments.php` | Department Management (add, edit, delete, Doctor assign) |
| `users.php` | Manage Users (list + AJAX search + Activate/Deactivate) |
| `process_login.php` | Login form handler |
| `process_logout.php` | Logout handler |
| `process_staff.php` | Staff create/update handler (validation + database) |
| `process_department.php` | Department create/update/delete handler |
| `process_user.php` | User Activate/Deactivate handler |
| `search_users.php` | AJAX endpoint, JSON array ফেরত দেয় |
| `script.js` | শুধু `users.php`-র AJAX search (`XMLHttpRequest`) |
| `style.css` | এখন ফাঁকা placeholder; সব page link করে রেখেছে |
| `.htaccess` | Directory listing বন্ধ; browser থেকে `config.php` ও `database.sql` খোলা বন্ধ |

নিয়ম: `xxx.php` page দেখায়, `process_xxx.php` form submit নিয়ে কাজ করে তারপর আবার page-এ redirect করে।

## 2. কী কী আছে

- Dashboard: Database থেকে active Doctor, Patient, Receptionist count এবং recent staff।
- Staff Management: Doctor/Receptionist add, edit, activate/deactivate।
- Department Management: Department add, edit, delete এবং active Doctor assign। Department fee পরিবর্তন করলে ঐ Department-এর Doctor fee update হয়।
- Manage Users: Patient, Doctor, Receptionist list এবং status update। Search `XMLHttpRequest` দিয়ে PHP endpoint থেকে JSON নেয়।
- Login / Session: প্রথম Admin account নিজেরা setup page দিয়ে তৈরি করবে; কোনো fixed password দেওয়া নেই।
- Cookie: শুধু optional `Remember my email`; password, role বা login state Cookie-তে রাখা হয় না।
- PHP validation, MySQLi procedural prepared statements, CSRF token এবং `htmlspecialchars()` output escaping।

## 3. যেগুলো ইচ্ছা করে করা হয়নি

- Midterm-এর পুরোনো `style.css` ও `script.js` ব্যবহার করা হয়নি। এখনকার `style.css` ফাঁকা placeholder (instructor-এর CSS rule নিশ্চিত নয়), আর `script.js`-এ শুধু AJAX user search আছে।
- `localStorage` নেই। CRUD, validation, status update সব PHP form/process ফাইল দিয়ে।
- Appointment module বা fake appointment rows নেই। Midterm-এর `86` ছিল hard-coded sample number। Shared appointment table না পাওয়া গেলে Dashboard-এ `Not connected` দেখাবে।
- কোনো fake Patient / Doctor / Receptionist seed record নেই।

## 4. XAMPP-এ চালানোর নিয়ম

1. XAMPP Control Panel খুলে **Apache** ও **MySQL** Start করো।
2. এই `Hospital_Admin_Module` folder-টি কপি করে `C:\xampp\htdocs\`-এর মধ্যে রাখো।
3. Browser-এ `http://localhost/phpmyadmin/` খোলো।
4. Import tab থেকে `Hospital_Admin_Module/database.sql` ফাইলটি import করো। এটি `carepoint_hospital` নামে একটি আলাদা local database ও `users`, `departments` table তৈরি করবে।
5. `config.php`-তে local MySQL connection values দেখো। Default XAMPP setting: host `localhost`, user `root`, password blank, database `carepoint_hospital`।
6. Browser-এ খোলো: `http://localhost/Hospital_Admin_Module/setup.php`
7. নিজের Admin name, email ও password দিয়ে প্রথম Admin account তৈরি করো। Password কমপক্ষে ৮ অক্ষরের হতে হবে।
8. এরপর `http://localhost/Hospital_Admin_Module/` খুলে Admin email/password দিয়ে Login করো।
9. প্রথমে Department তৈরি করো, তারপর Doctor/Receptionist account তৈরি করো।

**গুরুত্বপূর্ণ:** Live Server দিয়ে PHP চালানো যাবে না। অবশ্যই XAMPP Apache URL ব্যবহার করতে হবে।

কোনো page খুলে যদি `setup.php`-তে চলে যাও, তার মানে Database connect হচ্ছে না, table নেই (`database.sql` import হয়নি), অথবা এখনো Admin account তৈরি হয়নি। `setup.php` পেজেই কোনটা সমস্যা তা লেখা থাকে।

## 5. Database configuration বদলানো

`config.php`-এ `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` বদলানো যায়। Environment variable ব্যবহার করলেও হবে।

এখনকার `database.sql` একটি আলাদা local `carepoint_hospital` database-এর জন্য। Group-এর shared login/database schema এই upload-এ ছিল না। Final group integration-এর আগে group-এর SQL schema, login table, password column, role values ও appointment table-এর actual name দেখে query-গুলো মিলিয়ে নিতে হবে। (Query এখন প্রতিটা page/process ফাইলের ভিতরেই আছে; `login`-এর জন্য `process_login.php`, user/staff-এর জন্য `staff.php`, `users.php`, `process_staff.php`, `process_user.php`, `search_users.php` দেখো।) Shared DB-তে এই local `database.sql` অন্ধভাবে import করবে না।

যদি shared appointment table-এর নাম `appointments` হয় এবং একই database connection-এ access থাকে, তাহলে Dashboard সেটির row count দেখাতে পারে। অন্য নাম হলে `config.php`-এর `APPOINTMENTS_TABLE` value বদলাতে হবে।

## 6. Coding style

- Database access: MySQLi procedural (`mysqli_connect`, `mysqli_prepare`, `mysqli_stmt_bind_param`, `mysqli_stmt_execute`, `mysqli_fetch_assoc`)।
- Flat structure: কোনো MVC নেই, কোনো PHP class নেই, কোনো sub-folder নেই।
- Forms: regular HTML POST; Delete-ও POST।
- AJAX: `XMLHttpRequest`, JSON response, `JSON.parse`, `createElement`, `textContent`।
- JavaScript অন্য CRUD/validation/navigation কাজ করে না।

## 7. Quick test checklist

- [ ] Database import হয়েছে এবং first Admin account তৈরি হয়েছে।
- [ ] ভুল password দিয়ে Login ব্যর্থ হয়; সঠিক Admin দিয়ে Login হয়।
- [ ] Duplicate email দিয়ে Staff create ব্যর্থ হয়।
- [ ] Invalid name/email/role/department/fee/password server-side reject হয়।
- [ ] Doctor create/edit হয়; blank edit password দিলে আগের password hash থাকে।
- [ ] Receptionist create/edit হয়; Doctor-only field প্রয়োজন হয় না।
- [ ] Department add/edit/delete হয়; fee update Doctor-দের fee sync করে।
- [ ] User activate/deactivate হয়; Admin account toggle করা যায় না।
- [ ] Manage Users search-এ JSON response আসে এবং no-result state দেখা যায়।
- [ ] Unauthenticated AJAX request 401 পায়।
- [ ] Logout-এর পর protected page আর খোলে না।
- [ ] Source-এ `localStorage` নেই; `script.js`-এ শুধু AJAX search আছে।
- [ ] Dashboard-এ fake `86` appointment count নেই।

## 8. কীভাবে যাচাই করা হয়েছে

PHP 8.3 (built-in server) + MariaDB 10.11 দিয়ে পুরো flow চালিয়ে দেখা হয়েছে: setup, login/logout, Staff/Department CRUD ও validation, fee sync, status toggle, AJAX search (সঙ্গে Chromium browser test), CSRF ও login ছাড়া access বন্ধ। সব `.php` ফাইল `php -l` পাস করেছে। Windows XAMPP (Apache + MySQL)-এ আলাদা করে একবার চালিয়ে নিও।
