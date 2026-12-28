# PureVia: A Skin Care E-commerce System with Skin type Matching and Ingredient Compatibility

# Group Members: 
1. Abelido, Jasmin Joan - @abelidojasminjoan
2. Cuvin, Maria Dianne - @diannecuvs
3. Macadato, Ahmhida - @ahmhida
4. Tambe, Bryan Roi - @tambebryanroi

# Project Description
A web-based e-commerce system developed to provide customers with an easy, convenient, 
and personalized way to browse and purchase skincare products. The system offers a variety of skincare 
products and provides relevant product information to help customers make informed purchasing decisions.

# Technology Used
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Security Tools

# System Features
- Checkout and Order Placement 
- Shopping Cart
- Skin Type Matching
- Category Management
- Product Management
- Product Catalog, Search, and Filtering
- Ingredient Compatibility
- Order Management
- Administration Dashboard
- Payment Management 
- Customer Profile Management 
- Audit Logs

# Database 
purevia_db.sql

## MVC architecture

PureVia's application code lives in `app/Models`, `app/Views`, and
`app/Controllers`, with shared integrations in `app/Services` and security/bootstrap
helpers in `app/Core`. Existing public `.php` files are small URL entry points.
See [the architecture guide](docs/architecture.md) for the folder layout, request
flow, and where to edit each feature. Existing URLs, the local server command,
and the database schema are preserved.

# Installation/Setup

Requirements: PHP, MySQL/MariaDB (available through XAMPP), and Composer.

1. Open the PureVia project folder in Visual Studio Code.
2. Start MySQL in XAMPP. The terminal command below serves the website, so Apache is not required for the website. If using XAMPP's phpMyAdmin, also start Apache to access phpMyAdmin.
3. Create the `purevia_db` database in phpMyAdmin and import `database/purevia_db.sql`.
4. Configure the database connection and other required settings in `.env`. The main SQL file includes the required admin, staff, and customer roles; preserve these records if clearing application data.
5. Run `composer install` from the project root if the Composer dependencies are not installed.
6. Follow the [local PHP server setup](docs/local-php-server.md). The original web folders stay outside `public/`; local directory shortcuts let the exact command below serve them. There is no `routes` folder or `public/public` folder.
7. Open a terminal in the project root (the folder containing `public`, `config`, and `composer.json`) and run:

```powershell
php -S localhost:8000 -t public
```

8. Open http://localhost:8000/ in your browser. Keep the terminal running while using the website; press Ctrl + C to stop the server.


For the research-informed skin assessment and admin question bank, run
`php tools/migrate-skin-questions.php` after the existing skin-profile schema is installed.
See [assessment evidence, limitations and verification](docs/skin-assessment-evidence.md).


## Deploy to Render

Use the [Render deployment guide](docs/render-deployment.md) for Docker setup, hosted MySQL, environment variables, persistent uploads, email, and PayPal testing. The local PHP server command above remains supported.

## Return management

After updating an existing database, run `php tools/migrate-returns.php`. Customer return dialogs and Operations > Returns now support private evidence, return methods and admin review. See [docs/returns.md](docs/returns.md) for completion and stock rules.

## Configurable assessment questions

After updating, run `php tools/migrate-question-configuration.php`. See [docs/configurable-assessment.md](docs/configurable-assessment.md) for source citations, multiple mappings, answer weights and delete behavior.

## Delivery riders

Administrators create Rider accounts under Users. Riders complete the same email
verification and activation flow before signing in. Admin and staff use Deliveries
to assign active riders to Processing or Shipped orders. Riders see only their own
assigned deliveries and can start a delivery, record an unsuccessful attempt, or
confirm delivery. COD amounts are shown to the rider; payment verification remains
with the existing payment workflow.

For an existing database, run `php tools/migrate-deliveries.php` once. The migration
adds role 4 (rider) and the order-delivery assignment table without changing existing
accounts or orders. Fresh imports of `database/purevia_db.sql` include these records.
The Rider entry points live in `rider/`, with a local `public/rider` shortcut like
the existing admin and staff shortcuts. No sample rider accounts are created.
