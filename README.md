# SSyork

An artist-first music streaming and direct-to-fan marketplace prototype built with Laravel. SSyork combines album discovery, playlists and playback with a demo storefront for digital and physical releases and usage licences.

**Project status:** Complete. No further features are planned.

[Earlier demo version](https://youtu.be/bsYHjBq2RYw) · [Walkthrough](https://www.youtube.com/watch?v=bsYHjBq2RYw&t=247s) · [Architecture](docs/architecture.md) · [Installation](docs/installation.md)

## Design preview

![Design evolution comparison: a generic interface beside SSyork's editorial, tactile direction](docs/once-sonra.webp)

This is a before-and-after design comparison, not a screenshot of the running application. No in-app screenshots are currently checked into the repository.

## Product overview

- **Listen:** browse public albums, play tracks, create playlists, like music and follow artists.
- **Discover:** search albums, tracks, playlists and artist profiles.
- **Sell directly:** artists can list digital releases, physical editions and usage licences; digital items can use name-your-price.
- **Support artists:** demo orders record fee splits and artist earnings, and licence orders produce a printable certificate.
- **Manage an artist page:** view sales summaries and a consent-based fan list with CSV export.

The visual system uses an editorial, print-inspired direction: paper and ink tones, restrained accents, expressive typography and record-store references.

## Technology

| Area | Technologies |
| --- | --- |
| Server | PHP 8.1+, Laravel 10, Eloquent |
| Database | PostgreSQL (the Windows development helper targets PostgreSQL 15) |
| UI | Blade, Alpine.js, Tailwind CSS 3 |
| Frontend build | Vite 4, npm |
| Media | Laravel public storage disk; demo media and cover assets are seeded locally |

## Architecture

SSyork is a conventional Laravel monolith, not a collection of independently deployed services. Web routes dispatch to controllers; controllers coordinate Eloquent models and return Blade views; migrations define the PostgreSQL schema. Vite builds the CSS and JavaScript assets. The diagram and code map are in [the architecture guide](docs/architecture.md).

The marketplace is a **demo flow**: checkout records an order as paid without processing money. Fee and artist-earning amounts are stored on each order, but there is no payment provider, payout transfer, append-only ledger, event log or realtime event system.

## Setup

The complete setup guide, including prerequisites, the Windows PostgreSQL helper, demo data and non-Windows notes, is in [docs/installation.md](docs/installation.md). The short Windows path is:

```powershell
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
.\scripts\postgres.ps1 init  # once per local checkout
.\scripts\postgres.ps1 start
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>. The PostgreSQL helper is Windows-only and requires PostgreSQL 15 installed at its configured path.

## Demo accounts

The local demo seeder creates these accounts with the shared password `password`:

| Role | Email |
| --- | --- |
| Listener | `demo@ssyork.test` |
| Artist | `the-stranders@ssyork.test` |
| Artist | `white-lines@ssyork.test` |
| Artist | `killing-joke@ssyork.test` |
| Artist | `friends@ssyork.test` |

These credentials are for a local demo only. Do not reuse them in a deployed environment. The seeder runs from `migrate --seed` only when `APP_ENV=local` and there are no existing users; details are in the setup guide.

## Important limitations

- Checkout is simulated. It does not charge a card or transfer funds.
- Digital download delivery, physical fulfilment and tracking are not implemented.
- The artist dashboard shows demo earnings and payout estimates; it does not initiate or settle payouts.
- Fan contact details are included only after explicit consent; no email is sent.
- The current implementation is a portfolio/demo build, not a production commerce or licensing service.

## License

SSyork is available under the [MIT License](LICENSE). Copyright (c) 2026 Sena Sarıduman.

## Useful commands

```sh
php artisan route:list --except-vendor
php artisan test
npm run build
```

## Repository map

```text
app/Http/Controllers/   Request handling and page-level workflows
app/Models/             Eloquent models and relationships
database/migrations/    PostgreSQL schema history
resources/views/        Blade pages and layouts
resources/css, js/      Frontend source built by Vite
routes/web.php          Web routes
scripts/postgres.ps1    Windows-only local PostgreSQL helper
docs/                   Architecture and setup guides
```
