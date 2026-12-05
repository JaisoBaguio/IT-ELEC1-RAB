# Cusina Libre Ordering and Management System

IT-ELEC 1 (PHP) final project | Group RAB | Neighborhood Carinderia

Cusina Libre is a Laravel application for browsing affordable Filipino meals, placing same-day pickup orders, tracking orders, and managing the food catalog and inventory.

## Group members

| Member | Role |
|---|---|
| Jaiso Baguio | Project lead, integrator, QA and documentation |
| Christopher Ravina | Database and backend developer |
| Louie Abanid | Frontend and Blade developer |

The group reports that members collaborated on one laptop using the JaisoBaguio GitHub account. Repository commits record collective work rather than individual authorship.

## Requirements

- PHP 8.2 or compatible version, with the extensions required by Composer
- Composer and Git
- XAMPP with MySQL/MariaDB (Apache for phpMyAdmin)
- Web browser

## Installation (new local installation)

Start MySQL and Apache in XAMPP. In phpMyAdmin at http://localhost/phpmyadmin/, create an empty database named `cusina_libre`.

```powershell
cd C:\xampp\htdocs
git clone https://github.com/JaisoBaguio/IT-ELEC1-RAB.git
cd IT-ELEC1-RAB
# After the final tag is published:
git checkout final
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Edit your local `.env` file. Use your own database username and password; on a default local XAMPP installation the username is often `root` with an empty password.

```dotenv
APP_NAME="Cusina Libre"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cusina_libre
DB_USERNAME=YOUR_LOCAL_USERNAME
DB_PASSWORD=YOUR_LOCAL_PASSWORD
```

```powershell
php artisan optimize:clear
php artisan migrate --seed
```

Do not overwrite an existing `.env` or run `migrate:fresh` on an existing database. Use the seed command on a new installation; it may insert duplicate sample records if repeated.

### Create an administrator

Run `php artisan tinker` and enter the following commands individually. Replace the password placeholder with a strong local password. Create this account only if it does not already exist.

```php
$admin = new \App\Models\User;
$admin->name = 'Cusina Libre Administrator';
$admin->email = 'admin@cusinalibre.test';
$admin->password = \Illuminate\Support\Facades\Hash::make('REPLACE_WITH_YOUR_PASSWORD');
$admin->is_admin = true;
$admin->save();
exit
```

Do not commit or share the actual password or `.env` file.

### Run the application

```powershell
php artisan migrate:status
php artisan route:list
php artisan serve
```

Open http://127.0.0.1:8000.

## Pages and features

| Route | Purpose |
|---|---|
| `/` | Home and featured meals |
| `/about` | Organization, mission and vision |
| `/menu` | Database-driven menu, search and category filter |
| `/contact` | Validated contact form |
| `/orders/create` | Same-day pickup ordering |
| `/orders/status` | Order tracking by reference number |
| `/admin/login` | Administrator authentication |
| `/admin` | Dashboard |
| `/admin/menu` | Catalog CRUD |
| `/admin/menu/create` | Add menu item |
| `/admin/menu/{menu}/edit` | Edit menu item |
| `/admin/orders` | Order status management |
| `/api/catalog` | Public read-only JSON catalog endpoint |

## Database and safety

Domain tables: `categories`, `menu_items`, `orders`, `order_items`, `contact_messages`. Laravel's `users` table includes the administrator flag. Eloquent relationships connect categories to menu items and orders to order items. Order creation uses a transaction with stock row locking and rollback on failure. Menu items referenced by orders cannot be deleted. Forms use server-side validation, CSRF protection and Blade escaping. The application remembers the latest order reference in the session and uses flash messages.

## Testing

The group reported 18 passing manual functional tests covering public pages, validation, ordering, stock deductions, rollback, tracking, administration, CRUD, status updates, JSON output, responsive layout and access control. The M6 documentation records the cases and screenshots. These are group-reported results, not a claim of independent automated verification.

## Known limitations

Same-day pickup only; payment upon pickup; manually maintained inventory; no delivery, online payments or automated order notifications. Additional deployment and security testing are needed before public production use.

## Project status and milestone releases

- [x] [M1 - Project Proposal](https://github.com/JaisoBaguio/IT-ELEC1-RAB/releases/tag/m1)
- [x] [M2 - Database Design and Setup](https://github.com/JaisoBaguio/IT-ELEC1-RAB/releases/tag/m2)
- [x] [M3 - Public Pages](https://github.com/JaisoBaguio/IT-ELEC1-RAB/releases/tag/m3)
- [x] [M4 - Orders and Transactions](https://github.com/JaisoBaguio/IT-ELEC1-RAB/releases/tag/m4)
- [x] [M5 - Management Pages and API](https://github.com/JaisoBaguio/IT-ELEC1-RAB/releases/tag/m5)
- [x] [M6 - Final System and Documentation](https://github.com/JaisoBaguio/IT-ELEC1-RAB/releases/tag/final).
- [ ] M7 - Individual Written Defense

Repository: https://github.com/JaisoBaguio/IT-ELEC1-RAB

Final version (available once published): https://github.com/JaisoBaguio/IT-ELEC1-RAB/tree/final
