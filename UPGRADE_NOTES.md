# Project Upgrade: Roles, Middleware, CRUD publishing, Admin Dashboard

Date: 2025-08-28 07:32:07

## What I added

- **Roles & access control**
  - Migration: add `role` (admin/creator/user) and `is_active` to `users`
  - Middleware `role` to guard routes (`role:admin`, `role:creator,admin`)
  - Registered middleware alias in `bootstrap/app.php`

- **Post publishing workflow**
  - Migration: add `user_id`, `status` (draft|published), `published_at` to `posts`
  - Updated `Post` model with relationships, casts, and `scopePublished`
  - Patched `PostController`:
    - Creators see and manage only their own posts
    - `store()` auto-assigns `user_id`
    - `update()`/`destroy()` blocked if creator tries to edit others' posts
  - Admin-only publish/unpublish endpoints

- **Comments (for dashboard stats)**
  - `comments` table + `Comment` model

- **Admin**
  - `Admin\\DashboardController` + dynamic `resources/views/admin/dashboard.blade.php`
  - `Admin\\UserController` + `resources/views/admin/users/index.blade.php` (role change, enable/disable, delete)
  - Routes under `/admin/...` guarded by `role:admin`

- **Seeds**
  - `AdminSeeder` creates:
    - admin@example.com / password (role: admin)
    - creator@example.com / password (role: creator)

## New/Changed Files

- `database/migrations/*add_role_to_users_table.php`
- `database/migrations/*add_author_and_status_to_posts_table.php`
- `database/migrations/*create_comments_table.php`
- `app/Http/Middleware/RoleMiddleware.php`
- `bootstrap/app.php` (middleware alias added)
- `app/Models/Post.php` (rewritten with fillables/relations)
- `app/Models/User.php` (rewritten with fillables/helpers)
- `app/Models/Comment.php`
- `app/Http/Controllers/Admin/DashboardController.php`
- `app/Http/Controllers/Admin/UserController.php`
- `app/Http/Controllers/Admin/PostPublishController.php`
- `resources/views/admin/dashboard.blade.php` (dynamic)
- `resources/views/admin/users/index.blade.php`
- `routes/web.php` (admin & creator route groups appended)
- `database/seeders/AdminSeeder.php`
- `database/seeders/DatabaseSeeder.php` updated to call `AdminSeeder`

## How to run

1. Install deps if needed
   ```bash
   composer install
   npm install
   ```

2. Migrate & seed
   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminSeeder
   ```

3. Serve
   ```bash
   php artisan serve
   npm run dev
   ```

4. Login
   - Use your existing auth pages. Seed users:
     - admin@example.com / password
     - creator@example.com / password
   - If you don't have login wired yet, we can add Breeze quickly.

## Routes you now have

- Public blog: existing routes
- **Admin-only** (role: admin)
  - `GET /admin/dashboard`
  - `GET /admin/users`
  - `PUT /admin/users/{user}`
  - `DELETE /admin/users/{user}`
  - `POST /admin/posts/{post}/publish`
  - `POST /admin/posts/{post}/unpublish`

- **Creator or Admin**
  - `Route::resource('posts', PostController)` (no `show`)
  - `Route::resource('categories', CategoryController)` (no `show`)

## Next steps (optional)

- Add Policies for Post/Category for finer control.
- Add soft deletes for posts.
- Wire comments UI if you want users to comment.
- Replace static welcome text on the dashboard header with `auth()->user()->name`.

