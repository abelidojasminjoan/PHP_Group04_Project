# PureVia MVC architecture

PureVia uses PHP Models, Views, and Controllers. The application does not require a
framework or a new database schema.

```text
app/
  Core/          Bootstrap, authentication guards, sessions, CSRF, output encoding
  Controllers/   HTTP request handling and preparation of view data
    storefront/  Shopping, checkout, payment callbacks, and public pages
    account/     Customer and staff account management and authenticator screens
    admin/       Admin pages and product handlers
    staff/       Staff pages
    delivery/    Rider dashboard and shared admin/staff dispatch pages
    actions/     Existing form and JSON request handlers
    partials/    Data preparation for shared page components
    layouts/     Shared admin layout preparation
  Models/        Database access, domain rules, and feature query classes
  Services/      PayPal HTTP client, email, file scanning, encryption, and helpers
  Views/         HTML templates, layouts, and shared components
config/          Application, database, and mail configuration
public/          Public page entry points
account/         Existing account URL entry points
actions/         Existing form/JSON URL entry points
admin/           Existing admin URL entry points
staff/           Existing staff URL entry points
rider/           Rider dashboard and assigned-delivery URL entry points
assets/          CSS, JavaScript, images, and the Philippine address directory
uploads/         Uploaded images; private return evidence stays in storage
database/        SQL schema export
```

## Request flow

For example, `/admin/products/products.php` loads its small URL entry file, which
loads `app/Core/bootstrap.php` and then
`app/Controllers/admin/products/products.php`. The controller checks authorization,
uses the catalog model queries, prepares the form data, and loads
`app/Views/admin/products/products.php` in the same request scope.

Edit-product JSON follows `/admin/products/edit_product.php` into its controller;
`app/Models/ProductData.php` loads the record and revision. Product saves, CSRF
checks, transaction handling, inventory rules, and authorization stay in their
existing request flow. Views contain presentation code and no direct database calls.

The entry files preserve existing URLs; they are not backup copies of controllers.
Edit application behavior under `app/Controllers`, data operations under
`app/Models`, and markup under `app/Views`. Keep integration operations under
`app/Services`. Existing class/function names remain compatible with the application.
The bootstrap autoloader loads class files from Models, Services, and Core;
function libraries are explicitly required where needed.

## Local and deployed operation

Run the same command from the project root:

```powershell
php -S localhost:8000 -t public
```

Keep the public directory shortcuts described in `docs/local-php-server.md`.
They expose assets and the existing URL entry folders; `app` is never linked into
`public`. Root Apache rules also deny direct access to `app`.

The Docker image copies `app` along with the project and continues to serve
`public`. PayPal return/webhook URLs and Render environment variable names are
unchanged. No SQL import, database clear, or authenticator reset is required for
this refactor. Deploy the application files together so entry points and their
controllers are updated as one release.
