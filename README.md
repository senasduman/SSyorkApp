# Ssyork

Ssyork is an artist-first music app built with Laravel. It keeps the familiar streaming experience — albums, playlists, likes, a persistent player — and adds a **direct-to-fan store** on top of it: digital and physical sales, name-your-price, usage licensing, licence certificates, artist payouts and consented fan contact data.

The interface is built as two deliberately different surfaces. Listening stays calm and sparse: paper, ink, one record at a time. Buying and licensing reads like print: sheets, ledgers, perforated stubs and numbered certificates. Both share one palette and one type system, so the store does not feel bolted on.

---

## What is inside

### Listening
- Album and track pages with a persistent bottom player and queue
- Playlists, liked music, follows and public artist profiles
- Global search across albums, tracks, playlists and artists
- Responsive shell: desktop icon rail, mobile top bar

### Direct-to-fan marketplace
- Digital album sales with optional **name your price**
- Physical editions: vinyl, cassette, CD and merch, with stock tracking
- Licence offers: sync, commercial, mechanical, performance and personal
- Regional licensing: worldwide, Europe, North America, UK, Asia, Latin America, Africa
- One-off checkout that records a paid order, fee split and artist earnings
- Numbered licence keys and a printable **certificate of licence**
- Buyer receipts under “Your purchases”
- Artist sales dashboard with daily trend, format breakdown, top releases and payout schedule
- Consented fan list with CSV export and copy-emails

---

## Technology stack

| Layer | Choice |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 |
| Database | PostgreSQL 15 (project-local cluster) |
| Frontend | Blade, Alpine.js, Tailwind CSS 3, Vite 4 |
| Assets | Riso-style album covers shipped in `database/seeders/assets`, plus demo audio, copied to the `public` disk |

---

## Quick start (Windows PowerShell)

The repository ships with a project-local PostgreSQL cluster so you do not need a global database server.

```powershell
cd C:\Dev\SSyorkApp

# 1. Start the project PostgreSQL cluster (creates it on first run)
.\scripts\postgres.ps1 start

# 2. Install dependencies
composer install
npm install

# 3. Environment
copy .env.example .env
php artisan key:generate

# 4. Schema and demo content
php artisan migrate --seed
php artisan storage:link

# 5. Build assets and run
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>.

### Project-local PostgreSQL

| Setting | Value |
| --- | --- |
| Host | `127.0.0.1` |
| Port | `5433` |
| Database | `ssyork` |
| User | `ssyork` |
| Password | `ssyork_dev` |
| Data directory | `.pgdata` |

Manage it with:

```powershell
.\scripts\postgres.ps1 init      # initialise the cluster (first time only)
.\scripts\postgres.ps1 start
.\scripts\postgres.ps1 status
.\scripts\postgres.ps1 stop
.\scripts\postgres.ps1 restart
.\scripts\postgres.ps1 psql      # open a psql shell on the app database
```

The cluster uses the PostgreSQL 15 binaries at `C:\Program Files\PostgreSQL\15\bin`. Update `$PgBin` in `scripts/postgres.ps1` if you installed PostgreSQL elsewhere.

Required PHP extensions: `pdo_pgsql` and `pgsql` (enabled in `php.ini`).

---

## Demo accounts

All demo accounts use the password **`password`**.

| Role | Email | Notes |
| --- | --- | --- |
| Listener | `demo@ssyork.test` | Sam Yorker — follows artists, has purchases and one licence |
| Artist | `the-stranders@ssyork.test` | Owns *Acoustic In Brugge* and *Sunday Slow* |
| Artist | `white-lines@ssyork.test` | Owns *Big TV* |
| Artist | `killing-joke@ssyork.test` | Owns *In Excelsis* |
| Artist | `friends@ssyork.test` | Owns *To Lose My Life* |
| Artist | `lila-nord@ssyork.test` | Owns *Five* |

The demo listener cannot create or edit albums. Log in as an artist to open a store manager or the sales dashboard.

Demo seed data is created by `DemoContentSeeder` only in the `local` environment. If users already exist, run it explicitly:

```powershell
php artisan db:seed --class=DemoContentSeeder
```

---

## Marketplace model

### Store item types

| Type | What the buyer gets | Fee |
| --- | --- | --- |
| `digital` | Album download and streaming access; may use name-your-price | 15% (10% after €5,000 lifetime digital sales) |
| `physical` | Vinyl, cassette, CD or merch; optional stock | 10% |
| `license` | Usage rights plus a numbered certificate | 15% |

Fees are stored per order (`platform_fee_cents`) together with `artist_earnings_cents`, so historical orders keep the rate that applied when they were paid.

### Artist-first rules
- The artist remains the rights holder. Ssyork takes only a non-exclusive hosting, sales and promotion licence.
- Each licence certificate states the licensee, licensor, work, licence type, territory and the licensee’s stated use.
- Buyers may opt in to share their email with the artist. Without consent the address is used only for the receipt.
- Payouts are batched daily. The artist dashboard shows the cleared balance, amount paid out and the next payout date.
- Publisher/mechanical splits are out of scope for the demo; the data model keeps licensing separate from sales so they can be added later.

### Demo checkout — no real money
`OrderController` records a paid order immediately. There is no payment gateway, no card processing and no bank transfer. Every checkout page and receipt says so. Do not present this build as a live payment system.

### Key routes

| Route | Purpose |
| --- | --- |
| `GET /albums/{album}/store` | Artist store manager |
| `GET /store/{item}/checkout` | Buyer checkout |
| `POST /store/{item}/checkout` | Record a demo purchase |
| `GET /orders` | Buyer purchases |
| `GET /orders/{order}` | Receipt |
| `GET /orders/{order}/license` | Printable licence certificate |
| `GET /artist/sales` | Artist sales and payouts |
| `GET /artist/fans` | Consented fan list |

---

## Design system

- **Paper** — `#F2EAD9` base, `#E7DCC6` recessed, `#F4F1E8` sheet, `#FBF8F1` certificate
- **Ink** — `#171512`, used for text and rules; hierarchy comes from ink opacity, not from new colours
- **Accents** — rust `#C4552D`, mustard `#D9A62E`, moss `#2E4034`, clay `#A63D3D`, stamp red `#9E3B32`, archive blue `#2F5D7C`
- **Type** — Instrument Serif (display), Newsreader (editorial body), Archivo (UI), IBM Plex Mono (credits and data), Courier Prime (documents), Caveat (one marginal note per screen)
- **Depth** — layered paper and a fixed grain overlay; no glass, no glow, no large soft shadows
- **Geometry** — radii collapse to 2px; asymmetry and slightly imperfect alignment are intentional

Brand assets live in `public/images/`:

- `ssyork-mark.png` — fish mark, used as a rubber stamp, record label and favicon
- `ssyork-logo.png` — wordmark for light backgrounds
- `ssyork-logo-light.png` — wordmark for dark backgrounds

Demo album covers live in `storage/app/public/albums/covers` and are served through the `public/storage` symlink.

---

## Tests and checks

```powershell
php artisan route:list --except-vendor
php artisan test
npm run build
```

The build may print non-fatal PostCSS module-type and stale Browserslist warnings.

---

## Project layout

```
app/
  Http/Controllers/      Album, playlist, search, store, orders, artist sales
  Models/                Album, Song, Playlist, StoreItem, Order, OrderItem
database/
  migrations/            Core music tables plus store_items, orders, order_items
  seeders/               DemoContentSeeder: users, albums, covers, audio, store, orders
resources/views/
  albums/store.blade.php Artist store manager
  store/checkout.blade.php
  orders/                Purchases, receipt, licence certificate
  artist/                Sales dashboard, fan list
  layouts/               App shell, rail, top bar, guest layout
scripts/
  postgres.ps1           Project-local PostgreSQL helper
```

---

## Architecture & Reverse-Engineering Guide

The system is organised around explicit boundaries rather than around framework convention, so each layer has exactly one reason to change. The client renders state and owns nothing else; the contract declares what a caller may ask for; the domain core holds the rules; persistence stores facts. Behaviour is described with named domain events instead of scattered flags, and records that move money are written once and never edited, so any past balance can be recomputed rather than guessed. The core imports no HTTP, view or storage code, which means the same rules can run from a scheduled payout job, a CLI command or a test without booting the web stack.

<img src="docs/architecture.webp" width="100%" alt="Layered architecture: client, API contract, domain core, persistence, with a dashed realtime feedback path">

The same map as source, so it can be edited and reviewed in diffs:

```mermaid
flowchart TB
    subgraph CLIENT["Client"]
        UI["UI Layer"]
        CS["Client State"]
    end

    subgraph CONTRACT["API Contract"]
        TC["Typed Contract"]
        RT["Realtime Events"]
    end

    subgraph CORE["Domain Core"]
        CAT["Catalog"]
        PLAY["Playback"]
        COM["Commerce"]
        LIC["Licensing"]
        LEDGER["Payout Ledger"]
    end

    subgraph STORE["Persistence"]
        PG[("PostgreSQL")]
        OBJ[("Object Storage")]
        LOG[("Event Log")]
    end

    UI --> CS
    CS --> TC
    TC --> CAT
    TC --> PLAY
    TC --> COM
    TC --> LIC
    CAT --> PG
    CAT --> OBJ
    PLAY --> PG
    PLAY --> OBJ
    COM --> LIC
    COM --> PG
    LIC --> LEDGER
    LIC --> PG
    LEDGER --> PG
    CAT --> LOG
    COM --> LOG
    LIC --> LOG
    LEDGER --> LOG
    LOG -.->|derived| RT
    RT -.->|feedback only| UI

    classDef corebox stroke-width:2px
    class CAT,PLAY,COM,LIC,LEDGER corebox
```

**Layers.**

| Layer | Owns | Must never |
| --- | --- | --- |
| Client | rendering, local queue, optimistic updates | decide price, entitlement or licence scope |
| API Contract | operation names, payload shapes, validation, error codes | hold business rules |
| Domain Core | catalog, playback entitlement, commerce, licensing, payouts | perform I/O or serialise output |
| Persistence | durable rows, media bytes, event log | make business decisions |

### How to read it

1. Start at the entry point of the behaviour in `Typed Contract`. It names the operation, the payload and the errors, so the contract alone tells you what is legally askable.
2. Follow the single arrow into the module inside `Domain Core` that owns the rule — `Catalog`, `Playback`, `Commerce`, `Licensing` or `Payout Ledger`. If an operation touches two modules, the arrow between them is the actual business rule (a sale creates a licence; a licence creates a payout entry).
3. Check what the module writes: a row in `PostgreSQL`, bytes in `Object Storage`, or an event in `Event Log`. Any state the client can see must be traceable to one of those three.
4. To explain a number on screen, walk the same path backwards: `Event Log` and `PostgreSQL` hold the inputs, the module holds the formula, the contract holds the field name.
5. Treat the dashed path as a cache. `Realtime Events` is rebuilt from `Event Log` and must be droppable at any time; if a screen only works because of a realtime message, the design is broken.

### Rights and licensing lifecycle

```mermaid
stateDiagram-v2
    [*] --> Draft : ItemDrafted
    Draft --> Published : ItemPublished
    Published --> Listed : OfferListed
    Listed --> Delisted : OfferWithdrawn
    Delisted --> Listed : OfferRelisted
    Listed --> Purchased : SaleCompleted
    Listed --> Licensed : LicenceGranted
    Purchased --> Settled : PayoutSettled
    Licensed --> Settled : PayoutSettled
    Settled --> [*]
```

Every arrow is a named domain event with a single owner, and every event is appended to `Event Log` before the next transition is allowed. `Purchased` and `Licensed` are separate states because a sale transfers an object while a licence grants limited, territorially scoped use — collapsing them loses the information a certificate has to print. `Settled` is terminal for the record, not for the event log.

### Design decisions that make reverse engineering straightforward

| Decision | What it gives you |
| --- | --- |
| Framework-agnostic domain core | Business rules are testable without HTTP, a database or a rendered view; the delivery mechanism can change without touching pricing, entitlement or licence logic. |
| Contract-first API | One place lists every operation, payload and error code; route changes show up as contract diffs instead of as runtime surprises. |
| Append-only ledger | Balances are derived from immutable entries, so any payout can be recomputed and audited instead of trusted. |
| Explicit state machines | No boolean soup: every legal transition has a name, a precondition and an owner, and illegal transitions fail loudly. |
| Single vocabulary | `Order`, `Item`, `Licence`, `Territory` mean the same thing in the UI, the contract and the schema, so no translation layer can drift. |
| Deterministic playback | Queue, entitlement and resume position are resolved by rules, not by client guesswork, which makes playback reproducible in tests. |
| Stable module boundaries | Dependency direction is fixed — core never imports outward — so the blast radius of a change is visible from the import graph. |

### Where to look first

- `<contracts-package>` — operation names, payload shapes and error codes. Read this before reading controllers.
- `<licensing-module>` — licence scope, territory, exclusivity and the fields a certificate prints.
- `<ledger-module>` — fee split, earnings, payout batching and the settlement rule.
- `<catalog-module>` — album, track and media references, plus what counts as publishable.
- `<web-app>` — rendering only. Anything here that looks like a rule belongs one layer down.

### How this repository maps onto the diagram

The demo ships as a Laravel monolith, so the boundaries are folders rather than packages. `routes/web.php` and the controllers form the typed contract; `app/Models` holds the domain records and their rules; migrations plus PostgreSQL are persistence, and `storage/app/public` is object storage. Two boxes have no implementation here: `Event Log` and `Realtime Events` are design targets, and the demo derives state directly from tables. Order rows keep the fee rate that applied when they were paid, which is the append-only property this build actually enforces.

---

## Known limits

- Checkout is a demo and does not charge a card.
- Digital downloads are not generated; the receipt explains this.
- Physical fulfilment and tracking are not implemented.
- Fan export is client-side CSV from the consented list.
- The email in the seed data and receipts is illustrative; no mail is sent.

---

## Demo

Static interface demo: <https://ssyork-static-demo.vercel.app/>

<!--
    Hero banner goes here when produced: docs/hero.png
    Brief and constraints: docs/readme-assets.md
-->

### Live walkthrough

Project walkthrough: <https://www.youtube.com/watch?v=bsYHjBq2RYw&t=247s>

### Design evolution

<img src="docs/once-sonra.webp" width="100%" alt="Before and after: a generic gradient-and-glass interface beside the editorial, tactile design used today">
