JASTIP Project — Project Structure and File Explanations

Overview
--------
This document summarizes the main folders, files, and responsibilities in the JASTIP project workspace. It is intended as a quick reference for developers who want to understand where to find code and how parts connect.

Top-level folders
-----------------
- app/
  - Contains application PHP classes (Controllers, Models, Middleware). Key controllers used here:
    - app/Http/Controllers/OrderController.php — business logic for buyer/jastiper dashboards and order lifecycle.
    - app/Http/Controllers/AdminController.php — admin dashboard controller (renders admin view and gathers metrics).

- bootstrap/, config/, storage/, vendor/ — standard Laravel runtime/config and vendor dependencies.

- database/
  - migrations/ — Laravel migrations that create database tables. New migrations for this project include:
    - 2026_08_19_000001_create_users_table.php (guarded to avoid collision)
    - 2026_08_19_000002_create_travelers_table.php
    - 2026_08_19_000003_create_requests_table.php
    - 2026_08_19_000004_create_orders_table.php
    - 2026_08_19_000005_create_payments_table.php
    - 2026_08_19_000006_create_contents_table.php
    - 2026_08_19_000007_create_analytics_events_table.php
    - 2026_08_19_000008_create_app_users_table.php (app_users used for app auth to avoid colliding with existing users table)
  - seeders/ — seeders that populate demo data used by UI (AppUsersTableSeeder, TravelersTableSeeder, RequestsTableSeeder, OrdersTableSeeder, PaymentsTableSeeder, ContentsTableSeeder, AnalyticsSeeder). DatabaseSeeder calls these.

- public/
  - Web-accessible assets. Key added files:
    - public/jastip-hub.css — theme & layout styles for the mockup
    - public/jastip-hub.js — lightweight vanilla JS interactions and micro-animations
    - public/img/ — contains uploaded images used by the hero and logo.

- resources/views/
  - Blade templates used to render pages. Important views:
    - resources/views/home.blade.php — public landing / mockup page
    - resources/views/admin/dashboard.blade.php — admin dashboard mockup
    - resources/views/pembeli/dashboard.blade.php — buyer dashboard
    - resources/views/auth/login.blade.php — login form (posts to /login)

- routes/web.php — main web routes and small inline auth logic (login/logout). It routes to controllers for dashboards and the order flows.

Key runtime flows
-----------------
- Authentication flow (current dev setup): login form posts to POST /login (login.submit). The handler authenticates against app_users table (app_users seeded) and stores app_user_id & app_user_role in session. After successful login, user is redirected to the buyer dashboard (pembeli.dashboard). Logout clears session and redirects to home.

- Dashboard & data: The admin dashboard is rendered by AdminController@dashboard. The buyer and jastiper dashboards are served by OrderController. Requests, travelers, orders and payments are represented via the respective tables created by the migrations and seeded for demo.

Notes & Recommendations
-----------------------
- app_users table was introduced to avoid damaging the existing users schema in the project. If you prefer to use Laravel's native Auth guard, migrate the app_users data into the main users table and update the User model / auth config.
- Migrations are guarded with Schema::hasTable checks to avoid failing on DBs with existing, mismatched schemas. This makes the migration process safer in shared environments.
- Seeders are defensive: some seeders use Schema::getColumnListing() to only insert columns that exist on the target table. This reduces risk of seeding failing against pre-existing tables with a different layout.

Where to look next
------------------
- To change login behavior: routes/web.php (login handler) and resources/views/auth/login.blade.php
- To change dashboard visuals: resources/views/admin/dashboard.blade.php and public/jastip-hub.css
- To add real persistence/operations: app/Http/Controllers/OrderController.php and the respective model classes (app/Models/). Add API endpoints and link UI actions to them.

If you want, I can:
- Add per-file inline comments to key files (controllers, routes, principal views, migrations, seeders, assets) — this will help new devs read the code quickly.
- Convert app_users to the main users table and enable Laravel's Auth scaffolding.
- Add middleware-based auth guard that checks session app_user_id and enforces role-based access for admin/jastiper pages.

