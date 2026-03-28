## Setup and Installation Instructions

1. **Navigate to the project directory:**
Open your terminal and make sure you are in the application root.

2. **Install PHP and Node dependencies:**
```bash
composer install
npm install
npm run build
```

3. **Environment Configuration:**
If you haven't already, copy `.env.example` to `.env` and set up your PostgreSQL database credentials:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_assignment
DB_USERNAME=postgres
DB_PASSWORD=
```
Make sure to create an empty `laravel_assignment` database inside pgAdmin/Postico/psql before proceeding. Then, generate the application key:
```bash
php artisan key:generate
```

4. **Run Migrations and Seeders:**
This will build your database schema and pre-populate your application with test users and articles allowing immediate testing.
```bash
php artisan migrate:fresh --seed
```

5. **Serve the Application:**
```bash
php artisan serve
```
By default, the application will be available at [http://localhost:8000](http://localhost:8000).

## Testing the Roles

The Database Seeder (`database/seeders/DatabaseSeeder.php`) generates default accounts you can use to test authorization functionality. 

**All accounts have the password:** `password`

### Test User 1
- **Email:** `user1@example.com`
- **Role:** User
- **Capabilities:** Can see their own articles. Has a "Create Article" button. Can edit/delete their own populated article.

### Test User 2
- **Email:** `user2@example.com`
- **Role:** User
- **Capabilities:** Can only see their specific articles. Cannot see or edit User 1's articles.

### Moderator
- **Email:** `moderator@example.com`
- **Role:** Moderator
- **Capabilities:** Can see articles from both User 1 and User 2. Has Edit/Delete access over everything. **Does not** see the "Create Article" button and cannot spoof creating one.

## Review Guide for Instructor

- **Policies**: Roles are strictly gated inside `app/Policies/ArticlePolicy.php`.
- **Controllers**: Routing checks are managed securely utilizing `Gate::authorize()` inside `app/Http/Controllers/ArticleController.php`.
- **Views**: The UI conditionally locks components corresponding to user roles. Found inside `resources/views/articles/` (e.g. `index.blade.php`).
- **Migrations**: Look in `database/migrations/` for schema setups mapping keys accurately, notably cascading rules upon user deletion and handling the `role` enum.
# php-6
