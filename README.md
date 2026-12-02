# Keeldesk

Invoice Food is the operating desk Keeldesk uses in Sydney for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Keeldesk](docs/screenshots/dashboard.svg)

Invoice Food is the restaurant desk Keeldesk runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keeldesk
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0137`
- Three roles: owner, lead, and floor
- Sample rows that name Keeldesk and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 237 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keeldesk uses Invoice Food to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0137`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keeldesk only.

## Books

### Invoice Food

Table `b0137_record`.

- **Invoice number** (`invoice_no`, string)
- **Bill to** (`bill_to`, string)
- **Issued** (`issued_on`, date)
- **Table** (`table_code`, string)
- **Pass note** (`pass_note`, text)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Invoice Food record 1 · Elena Vogel Keeldesk · Keeldesk · 2643.00
- Invoice Food record 2 · Jonas Novak Keeldesk · Keeldesk · 2667.00
- Invoice Food record 3 · Ines Vogel Keeldesk · Keeldesk · 2691.00
- Invoice Food record 4 · Hugo Novak Keeldesk · Keeldesk · 2715.00

### Accounts · Invoice Food

Table `b0137_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Invoice Food party 1 · Greta Vogel Keeldesk · Keeldesk · 2654.00
- Invoice Food party 2 · Luca Novak Keeldesk · Keeldesk · 2678.00
- Invoice Food party 3 · Freya Vogel Keeldesk · Keeldesk · 2702.00
- Invoice Food party 4 · Mateo Novak Keeldesk · Keeldesk · 2726.00

### Money · Keeldesk

Table `b0137_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Invoice Food cash 1 · Clara Vogel Keeldesk · Keeldesk · 2665.00
- Invoice Food cash 2 · Soren Novak Keeldesk · Keeldesk · 2689.00
- Invoice Food cash 3 · Petra Vogel Keeldesk · Keeldesk · 2713.00
- Invoice Food cash 4 · Nolan Novak Keeldesk · Keeldesk · 2737.00

### Crew · Sydney

Table `b0137_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Invoice Food crew 1 · Elena Vogel Keeldesk · Keeldesk · 2676.00
- Invoice Food crew 2 · Jonas Novak Keeldesk · Keeldesk · 2700.00
- Invoice Food crew 3 · Ines Vogel Keeldesk · Keeldesk · 2724.00
- Invoice Food crew 4 · Hugo Novak Keeldesk · Keeldesk · 2748.00

### Suppliers · Invoice Food

Table `b0137_supply`.

- **Supplier** (`supplier_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Invoice Food supply 1 · Greta Vogel Keeldesk · Keeldesk · 2687.00
- Invoice Food supply 2 · Luca Novak Keeldesk · Keeldesk · 2711.00
- Invoice Food supply 3 · Freya Vogel Keeldesk · Keeldesk · 2735.00
- Invoice Food supply 4 · Mateo Novak Keeldesk · Keeldesk · 2759.00

### Diary · Keeldesk

Table `b0137_diary`.

- **Entry** (`entry_title`, string)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Invoice Food diary 1 · Clara Vogel Keeldesk · Keeldesk · 2698.00
- Invoice Food diary 2 · Soren Novak Keeldesk · Keeldesk · 2722.00
- Invoice Food diary 3 · Petra Vogel Keeldesk · Keeldesk · 2746.00
- Invoice Food diary 4 · Nolan Novak Keeldesk · Keeldesk · 2770.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keeldesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Keeldesk | manager@invoice-food.test | password | Money, crew, and suppliers |
| Jonas Novak Keeldesk | staff@invoice-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Food**. The first sample already there is “Invoice Food record 1 · Elena Vogel Keeldesk · Keeldesk”.
3. The lead checks **Money · Keeldesk** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Invoice Food**.
5. The day closes with a line on **Diary · Keeldesk**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keeldesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keeldesk uses it for the desk assistant: draft a reply, summarize **Diary · Keeldesk**, or turn a restaurant note into a customer message in the language of Australia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Keeldesk uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `KEEL-0137`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Food stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keeldesk in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

