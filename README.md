# Authentication-Based Laravel API

This repository contains a clean, modular **Laravel 12 API** for user authentication, including:

- Register, Login, Logout
- Profile management
- Change password
- Forgot password & Reset password
- Sanctum API token authentication
- API responses with a unified format
- Service layer architecture for clean business logic
- BaseFormRequest for centralized validation

---

## Installation

1. Clone the repository:

```bash
git clone git@github.com:KarimZakaria/Authentication-Based.git
cd Authentication-Based
```

2. Copy `.env.example` and configure environment variables:

```bash
cp .env.example .env
```

3. Install dependencies:

```bash
composer install
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Run migrations:

```bash
php artisan migrate
```

6. Start the development server:

```bash
php artisan serve
```
