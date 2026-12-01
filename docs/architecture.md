# Architecture

SSyork is implemented as a Laravel 10 monolith. This guide describes the checked-in application; proposed services or subsystems are not presented as implemented components.

## Request and rendering flow

```mermaid
flowchart TD
    Browser[Browser]
    Routes[Web routes<br/>routes/web.php]
    Controllers[Controllers<br/>app/Http/Controllers]
    Models[Eloquent models<br/>app/Models]
    Database[(PostgreSQL<br/>migrations define schema)]
    Views[Blade views<br/>resources/views]
    Assets[CSS and JavaScript<br/>resources/css and resources/js]
    Vite[Vite build<br/>public/build]
    Media[Local public storage<br/>storage/app/public]

    Browser --> Routes --> Controllers
    Controllers --> Models --> Database
    Controllers --> Views --> Browser
    Assets --> Vite --> Browser
    Controllers --> Media
```

- `routes/web.php` declares authenticated web routes for profiles, albums, playlists, search, store items, orders, licences and artist pages.
- Controllers validate requests, apply authorization checks and coordinate persistence. For example, `OrderController` creates an `Order` and its `OrderItem` within a database transaction.
- Eloquent models in `app/Models` express table mappings, relationships and small model-level helpers. Migrations in `database/migrations` define the schema.
- Blade templates render the pages. Alpine.js, Tailwind CSS and Vite provide the interactive and compiled frontend assets.
- Demo covers and audio use Laravel storage; `php artisan storage:link` exposes the public storage directory during local development.

## Marketplace data flow

A checkout request validates buyer details and item-specific fields, calculates a demo price and fee split, and writes an order plus its line item in a transaction. The order stores the subtotal, platform fee, artist earnings, status and paid timestamp; licence orders also receive a generated key and printable certificate data. Stock is decremented for physical items.

The persisted `paid` status is simulated: there is no payment gateway or external confirmation. The artist sales and fan pages aggregate these order rows. The displayed payout figures are estimates only; no payout job or bank transfer is implemented. Orders are not maintained as an immutable event ledger, and the application has no event-sourced or realtime architecture.

## Where to look

| Concern | Source |
| --- | --- |
| Web entry points | `routes/web.php`, `routes/auth.php` |
| Checkout and receipts | `app/Http/Controllers/OrderController.php` |
| Store listings | `app/Http/Controllers/StoreItemController.php`, `app/Models/StoreItem.php` |
| Artist reports | `app/Http/Controllers/ArtistSalesController.php` |
| Order records | `app/Models/Order.php`, `app/Models/OrderItem.php` |
| Database schema | `database/migrations/` |
| UI pages | `resources/views/` |
| Seeded demo content | `database/seeders/DemoContentSeeder.php` |
| Frontend build | `vite.config.js`, `resources/css/`, `resources/js/` |

## Boundaries and limitations

The controllers, models and Blade views are framework-coupled parts of a single application; there is no separate typed API contract or framework-independent domain package. `routes/api.php` exists, but the marketplace and listening flows described in the README use web routes. The database is the source of persisted application state; no event log or realtime feedback path is present.

These boundaries keep the architecture description aligned with the actual code and make the project's demo-only payment, delivery and settlement limitations explicit.
