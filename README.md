# HA Backend

A small Laravel API that sits between the public internet and a private Home Assistant instance. It exists for one immediate reason: **the HA long-lived access token must never live in client-side code again.**

## The problem this solves

The energy dashboard (`energia.html`) used to call the Home Assistant REST API directly from the browser, with the auth token hardcoded in the page's JavaScript. Anyone who viewed the page source had full API access to the HA instance — including, in principle, the ability to call services, not just read sensor states.

This backend takes over that job:

- The HA token lives only in this app's server-side `.env`, never shipped to a browser.
- `ha.sielata.com.pl` is meant to serve **API traffic only** — no static files, no dashboards hosted on it.
- The browser talks to this API instead (`extha.sielata.com.pl`), which then talks to Home Assistant server-to-server.

## What it does today

One read-only endpoint that mirrors what `energia.html` used to fetch directly:

- PV production
- Battery power flow / state of charge
- Home load
- EV charging power
- Grid import/export

No authentication yet — deliberately. At this stage the API is read-only (sensor states only), so the risk is limited, and adding auth now would be effort spent before it's needed.

## Stack

- Laravel, running locally via **Sail** (Docker) — MariaDB instead of MySQL, to match the database already used for other projects on the same hosting account (separate tables, same instance).
- Deployed to shared hosting (Hostido) on the `extha.sielata.com.pl` subdomain — deployed via `git pull` over SSH, not via Docker (the hosting plan doesn't support running containers).

## Roadmap

Rough order, not committed:

1. ~~Read-only proxy for the current dashboard sensors~~ (this)
2. Replace `energia.html` with a Laravel Blade view served from here, so the token never touches HA's own hosting at all
3. Broader data collection from other HA entities, stored in the database, for history/trends rather than just live values
4. A proper client (likely React, possibly shipped as a PWA) with charts and basic analysis
5. Device control that bypasses HA entirely for latency/reliability reasons (e.g. a go-e EV charger) — **this is the point where authentication (Laravel Sanctum) becomes non-negotiable**, since it stops being read-only

## Local development

```bash
./vendor/bin/sail up -d
./vendor/bin/sail shell   # or: docker compose exec mysql bash
```

Compose project name is `laravel.ha` — don't rely on the default `laravel` project name for volumes; this hosting machine has multiple unrelated Laravel projects and Docker volume names collide across them if you're not careful.
