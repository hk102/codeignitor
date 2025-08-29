# PHP to Laravel Migration Project

## Table of Contents
1. [Project Overview and Description](#project-overview-and-description)
2. [Prerequisites and Dependencies](#prerequisites-and-dependencies)
3. [Installation and Setup Instructions](#installation-and-setup-instructions)
4. [Usage Guidelines and Examples](#usage-guidelines-and-examples)
5. [Migration Summary and Key Changes](#migration-summary-and-key-changes)
6. [Library Mappings and Upgrades](#library-mappings-and-upgrades)
7. [Configuration Changes](#configuration-changes)
8. [Testing Instructions](#testing-instructions)
9. [Troubleshooting Guide](#troubleshooting-guide)
10. [Contributing Guidelines](#contributing-guidelines)

---

## 1. Project Overview and Description

This project migrates a legacy PHP CodeIgniter application to a modern Laravel framework. The migration includes full modernization of code syntax, APIs, dependencies, configuration, and testing infrastructure. All core logic, configuration, and libraries have been mapped to Laravel equivalents, ensuring maintainability, scalability, and security.

**Source:** CodeIgniter PHP Project  
**Target:** Laravel (latest version)

---

## 2. Prerequisites and Dependencies

- **PHP >= 8.1**
- **Composer** (Dependency Manager)
- **MySQL/MariaDB** (or compatible database)
- **Node.js & npm** (for frontend assets, if applicable)
- **Required Laravel Packages:**
  - `laravel/framework`
  - `laravelcollective/html` (Form & HTML helpers)
  - Other dependencies as defined in `composer.json`

---

## 3. Installation and Setup Instructions

1. **Clone the Repository:**
   ```bash
   git clone <your-repo-url>
   cd laravel_new_project
   ```
2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```
3. **Copy and Configure .env:**
   - Duplicate `.env.example` as `.env` if not present.
   - Set your database credentials and other environment variables in `.env`.
4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```
5. **Run Database Migrations:**
   ```bash
   php artisan migrate
   ```
6. **(Optional) Install Node Dependencies:**
   ```bash
   npm install && npm run dev
   ```
7. **Cache Configuration:**
   ```bash
   php artisan config:cache
   ```

---

## 4. Usage Guidelines and Examples

- **Start the Development Server:**
  ```bash
  php artisan serve
  ```
- **Access the Application:**
  Visit [http://localhost:8000](http://localhost:8000) in your browser.
- **Example: Creating a User via Controller**
  ```php
  // app/Http/Controllers/UserController.php
  use App\Models\User;
  use Illuminate\Http\Request;

  public function store(Request $request) {
      $validated = $request->validate([
          'name' => 'required|string',
          'email' => 'required|email|unique:users',
      ]);
      $user = User::create($validated);
      return response()->json($user);
  }
  ```
- **Blade Template Example:**
  ```blade
  <!-- resources/views/users/create.blade.php -->
  <form method="POST" action="{{ route('users.store') }}">
      @csrf
      <input type="text" name="name" required>
      <input type="email" name="email" required>
      <button type="submit">Create User</button>
  </form>
  ```

---

## 5. Migration Summary and Key Changes

- **Configuration Files Migrated:**
  - CodeIgniter's `autoload.php`, `config.php`, `database.php` → Laravel's `config/app.php`, `config/database.php`, `.env`
- **Autoloading:**
  - Composer and Laravel service providers replace CodeIgniter's autoload.php logic.
- **Session & CSRF:**
  - All session and CSRF settings migrated to Laravel's configuration and middleware.
- **Database:**
  - Database settings mapped to Laravel's Eloquent ORM and configuration files.
- **Helpers & Libraries:**
  - All helpers and libraries mapped to Laravel equivalents and registered via providers/aliases.
- **Testing Infrastructure:**
  - Comprehensive test suite created using PHPUnit and Laravel's testing utilities.

---

## 6. Library Mappings and Upgrades

| CodeIgniter Library         | Laravel Equivalent                                      |
|----------------------------|--------------------------------------------------------|
| codeigniter/framework      | laravel/framework                                      |
| form_validation            | laravel/validation (Illuminate\Validation)             |
| session                    | laravel/session (Illuminate\Session)                   |
| database                   | laravel/eloquent (Illuminate\Database\Eloquent)        |
| url_helper                 | laravel/helpers (Illuminate\Support\Facades\URL)       |
| html_helper                | laravelcollective/html (laravelcollective/html)         |
| form_helper                | laravelcollective/html (Form & Html Facade)             |
| CI_Controller              | App\Http\Controllers\Controller                        |
| CI_Model                   | Eloquent Model (App\Models)                            |
| CI_View                    | Blade Templates                                        |
| CI_Input                   | Illuminate\Http\Request                                |
| CI_Session                 | Illuminate\Session                                     |
| CI_Flashdata               | Session Flash Messages                                 |
| CI_Router                  | Laravel Routing (routes/web.php)                       |

---

## 7. Configuration Changes

- **Environment Variables:**
  - All sensitive and environment-specific settings moved to `.env`.
- **Application Settings:**
  - `config/app.php` updated for name, timezone, locale, providers, and aliases.
- **Database Settings:**
  - `config/database.php` and `.env` configured for MySQL/MariaDB, charset, collation, and driver.
- **Session & Security:**
  - Session, encryption, and CSRF settings migrated and secured.
- **Error Handling:**
  - Error views and logging paths set for Laravel's error handling.

---

## 8. Testing Instructions

- **Run All Tests:**
  ```bash
  php artisan test
  # or
  vendor/bin/phpunit
  ```
- **Test Suite Includes:**
  - Unit tests for models
  - Integration tests for service layer
  - Feature/API tests for controllers
  - Repository tests
  - Configuration and security tests
- **Testing Utilities Used:**
  - Laravel's `TestCase`, `RefreshDatabase`, etc.

---

## 9. Troubleshooting Guide

- **Common Issues:**
  - **Missing Dependencies:** Run `composer install` and `npm install` as needed.
  - **Database Connection Errors:** Verify `.env` credentials and database server status.
  - **Configuration Cache Issues:** Run `php artisan config:cache` after changing config files.
  - **Permission Issues:** Ensure `storage/` and `bootstrap/cache/` are writable.
  - **APP_KEY Missing:** Run `php artisan key:generate`.
- **Debugging Tips:**
  - Check Laravel logs in `storage/logs/`
  - Use `php artisan config:clear` to reset cached config
  - Use `php artisan migrate:status` to check migration status

---

## 10. Contributing Guidelines

- **Fork the Repository** and create your feature branch (`git checkout -b feature/your-feature`)
- **Commit your changes** (`git commit -am 'Add new feature'`)
- **Push to the branch** (`git push origin feature/your-feature`)
- **Create a Pull Request**
- **Coding Standards:**
  - Follow PSR-12 and Laravel best practices
  - Write tests for new features and bug fixes
  - Document public methods and classes with PHPDoc
- **Security:**
  - Never commit sensitive credentials or `.env` files
  - Report vulnerabilities via issues or email

---

## Version & Maintainers
- **Migration Version:** None
- **Maintainers:** Migration Team
- **Last Updated:** 2024-06

---

## License
This project is licensed under the MIT License.
