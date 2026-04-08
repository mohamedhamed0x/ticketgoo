# TicketGoo - Production Ready Guide

## Project Overview

TicketGoo is a multi-tenant ticketing platform for sports events, built with Laravel.

Main capabilities:

-   Event, league, team, stadium and ticket management
-   Public storefront for match discovery and checkout
-   Stripe payment flow with webhook verification
-   OTP and social authentication
-   Order status tracking and customer notifications
-   Dashboard for admins and tenant operations

This document covers local setup, production hardening, and deployment on Laravel Cloud.

---

## Production Readiness Audit Summary

This hardening pass included:

1. Full project audit (dependencies, routing, runtime, queue/scheduler, storage)
2. Production-oriented environment templates
3. Security hardening updates
4. Performance and indexing improvements
5. Queue and scheduler deployment guidance
6. Repository cleanup and deployment hygiene

Validated runtime:

-   Laravel: 12.56.0
-   PHP: 8.5.4
-   Vite build: successful
-   Production cache commands: successful

---

## Tech Stack

Backend:

-   Laravel 12
-   PHP 8.2+ (running on 8.5.4)
-   MySQL
-   Stancl Tenancy
-   Stripe PHP SDK
-   Laravel Sanctum

Frontend:

-   Blade templates
-   Tailwind CSS (Vite)
-   Vanilla JavaScript modules

Auth & Integrations:

-   OTP email flow (Microsoft Graph)
-   Social login (Google/Facebook/Apple)
-   Stripe Checkout + webhook

---

## Setup Instructions (Local) - خطوة بخطوة

1. Install dependencies

```bash
composer install
npm install
```

2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

3. Set database credentials in .env and run migrations

```bash
php artisan migrate
```

4. Link storage and build assets

```bash
php artisan storage:link
npm run build
```

5. Start local development

```bash
composer run dev
```

Or run services separately:

```bash
php artisan serve
php artisan queue:listen --tries=1
npm run dev
```

---

## Environment Configuration

### Files prepared

-   .env.example updated with production-safe defaults
-   .env.production.example added for deployment

### Key production values

-   APP_ENV=production
-   APP_DEBUG=false
-   APP_URL=https://your-domain.com
-   LOG_STACK=daily
-   LOG_LEVEL=warning
-   SESSION_SECURE_COOKIE=true
-   SESSION_SAME_SITE=lax
-   QUEUE_CONNECTION=database
-   QUEUE_AFTER_COMMIT=true

### New security env key

-   SECURITY_CSP

Used by SecurityHeaders middleware to control Content-Security-Policy.

---

## Database Setup

### Migrations

Run:

```bash
php artisan migrate --force
```

### New index optimization added

Added migration:

-   database/migrations/2026_04_08_120000_add_orders_runtime_indexes.php

Indexes added:

-   created_at
-   status + created_at
-   pay_status + created_at
-   event_id + created_at

These improve dashboard filtering, sorting, and operations around orders.

### Seeding

If seeders are needed in your environment:

```bash
php artisan db:seed --force
```

---

## Running the Project

Essential commands:

```bash
php artisan optimize:clear
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Queue worker:

```bash
php artisan queue:work --queue=default --tries=3 --max-time=3600
```

Scheduler run check:

```bash
php artisan schedule:run
```

---

## Production Deployment (Laravel Cloud)

### Step-by-step deployment

1. Push code to your Git provider (GitHub/GitLab/Bitbucket).
2. Create a new Laravel Cloud project and connect the repository.
3. Set build and deploy commands:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan migrate --force
php artisan storage:link
npm ci && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. Configure environment variables in Laravel Cloud using values from .env.production.example.
5. Provision managed services (MySQL/Redis if used).
6. Enable queue workers in Laravel Cloud process manager.
7. Enable scheduler in Laravel Cloud (or cron equivalent).
8. Deploy and verify health endpoint:

```text
/up
```

### Domain connection (GoDaddy DNS)

1. In Laravel Cloud, add your custom domain.
2. Copy the target record value provided by Laravel Cloud.
3. In GoDaddy DNS:
    - Use CNAME for subdomain (example: www -> cloud target)
    - Use A/ALIAS if instructed for apex domain
4. Wait for DNS propagation.
5. Enable HTTPS certificate in Laravel Cloud.
6. Update APP_URL to your final domain.

---

## Performance Optimizations Applied

Validated and ready commands:

-   php artisan config:cache
-   php artisan route:cache
-   php artisan view:cache
-   composer dump-autoload -o

Database optimization:

-   Added orders runtime indexes for high-frequency admin queries

N+1 review:

-   Core order, checkout, and listing controllers already use eager loading patterns
-   No immediate critical N+1 blocker found in key production paths

---

## Security Improvements Applied

### Implemented

1. Hardened HTTP response headers in SecurityHeaders middleware

    - X-Content-Type-Options
    - X-Frame-Options
    - Referrer-Policy
    - Permissions-Policy
    - Cross-Origin-Opener-Policy
    - Cross-Origin-Resource-Policy
    - HSTS only on secure requests
    - CSP support via SECURITY_CSP

2. Strengthened payment callback validation

    - Restricted session_id format
    - Restricted token format and length

3. Added throttle to payment verify route

    - throttle:120,1

4. Production-safe environment defaults

    - APP_DEBUG disabled
    - secure session cookie settings

5. Repository hygiene
    - removed obsolete temp_home.php temporary file
    - improved .gitignore for deploy/cache artifacts

---

## Queue & Scheduler

### Queue

-   Default queue driver: database
-   after_commit now controlled by QUEUE_AFTER_COMMIT=true

Recommended worker command:

```bash
php artisan queue:work --queue=default --tries=3 --max-time=3600
```

### Scheduler

Scheduled jobs are defined in routes/console.php.

Production cron:

```cron
* * * * * php /path/to/project/artisan schedule:run >> /dev/null 2>&1
```

---

## Storage & Assets

Storage:

```bash
php artisan storage:link
```

Assets:

```bash
npm ci
npm run build
```

FILESYSTEM_DISK for production is set to public in environment templates.

---

## Project Structure Explanation

Important folders:

-   app/Http/Controllers
    -   Website flow (storefront, checkout, payments)
    -   Dashboard/admin flow
-   app/Services
    -   Payment, checkout finalization, notifications, API integrations
-   app/Jobs
    -   Asynchronous email dispatch and background tasks
-   app/Observers
    -   Model lifecycle hooks (status notifications, etc.)
-   routes
    -   web.php for public + authenticated web routes
    -   api.php for webhook and API endpoints
    -   dashboard.php for admin panel routes
-   resources/views
    -   Blade templates for website and dashboard
-   database/migrations
    -   schema evolution and index tuning

---

## API / Webhooks

### Stripe webhook

-   POST /api/stripe/webhook

Used to verify Stripe events and mark checkout/order payment states.

### Public payment callback

-   GET /payment/verify

Used to verify checkout session and finalize order flow.

### Website API v1

-   /api/v1/website/register
-   /api/v1/website/login
-   /api/v1/website/social-login/{provider}
-   /api/v1/footballTickets

No n8n endpoint is currently configured in this project.

---

## Error Handling & Logging

Production guidance:

-   APP_DEBUG=false
-   LOG_STACK=daily
-   LOG_LEVEL=warning
-   LOG_DAILY_DAYS=30

All debug-style output should be avoided in production; this codebase uses structured logging for failures in payment/email critical paths.

---

## Deployment Readiness Checklist

-   Production env templates prepared
-   Security headers hardened
-   Payment callback validation strengthened
-   Queue after-commit made environment-driven
-   Order query indexes added
-   Route/config/view cache commands validated
-   Composer optimized autoload validated
-   Frontend build validated
-   Repository cleanup and ignore rules improved

---

## Troubleshooting

### 1) Payment verified but order not shown

-   Check Stripe webhook secret in STRIPE_WEBHOOK_SECRET
-   Confirm /api/stripe/webhook is reachable
-   Check storage/logs/laravel.log for payment token/finalization errors

### 2) Queue jobs not processing

-   Confirm queue worker process is running
-   Ensure QUEUE_CONNECTION matches available backend
-   Check failed jobs table:

```bash
php artisan queue:failed
```

### 3) Assets not loading in production

-   Run npm run build
-   Verify public/build exists
-   Ensure APP_URL matches deployed domain

### 4) SQLite tests fail with "could not find driver"

-   Enable PHP SQLite extension in local environment

---

## Future Improvements

1. Add automated performance profiling (query detector in non-production)
2. Introduce CSP nonce strategy to remove unsafe-inline gradually
3. Add CI pipeline for lint, tests, and deployment checks
4. Add centralized monitoring/alerting integration (Slack or Sentry)
5. Expand API rate limiting policies by endpoint sensitivity

---

## Quick Production Commands

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan migrate --force
php artisan storage:link
npm ci && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

This project is now documented and prepared for production rollout on Laravel Cloud.
