# Lumenforge

Spare Parts Inventory at Lumenforge is how a Amsterdam plant opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Lumenforge](docs/screenshots/dashboard.svg)

Spare Parts Inventory is the manufacturing desk Lumenforge runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenforge
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0204`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenforge and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 304 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenforge uses Spare Parts Inventory to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0204`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenforge only.

## Books

### Spare Parts Inventory

Table `b0204_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **On hand** (`on_hand`, int)
- **Released** (`released`, bool)
- **Reference** (`reference_code`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Spare Parts Inventory record 1 · Elena Moreau Lumenforge · Lumenforge · 3916.00
- Spare Parts Inventory record 2 · Jonas Costa Lumenforge · Lumenforge · 3940.00
- Spare Parts Inventory record 3 · Ines Moreau Lumenforge · Lumenforge · 3964.00
- Spare Parts Inventory record 4 · Hugo Costa Lumenforge · Lumenforge · 3988.00

### Accounts · Spare Parts Inventory

Table `b0204_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Spare Parts Inventory party 1 · Greta Moreau Lumenforge · Lumenforge · 3927.00
- Spare Parts Inventory party 2 · Luca Costa Lumenforge · Lumenforge · 3951.00
- Spare Parts Inventory party 3 · Freya Moreau Lumenforge · Lumenforge · 3975.00
- Spare Parts Inventory party 4 · Mateo Costa Lumenforge · Lumenforge · 3999.00

### Money · Lumenforge

Table `b0204_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Spare Parts Inventory cash 1 · Clara Moreau Lumenforge · Lumenforge · 3938.00
- Spare Parts Inventory cash 2 · Soren Costa Lumenforge · Lumenforge · 3962.00
- Spare Parts Inventory cash 3 · Petra Moreau Lumenforge · Lumenforge · 3986.00
- Spare Parts Inventory cash 4 · Nolan Costa Lumenforge · Lumenforge · 4010.00

### Crew · Amsterdam

Table `b0204_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Spare Parts Inventory crew 1 · Elena Moreau Lumenforge · Lumenforge · 3949.00
- Spare Parts Inventory crew 2 · Jonas Costa Lumenforge · Lumenforge · 3973.00
- Spare Parts Inventory crew 3 · Ines Moreau Lumenforge · Lumenforge · 3997.00
- Spare Parts Inventory crew 4 · Hugo Costa Lumenforge · Lumenforge · 4021.00

### Suppliers · Spare Parts Inventory

Table `b0204_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Spare Parts Inventory supply 1 · Greta Moreau Lumenforge · Lumenforge · 3960.00
- Spare Parts Inventory supply 2 · Luca Costa Lumenforge · Lumenforge · 3984.00
- Spare Parts Inventory supply 3 · Freya Moreau Lumenforge · Lumenforge · 4008.00
- Spare Parts Inventory supply 4 · Mateo Costa Lumenforge · Lumenforge · 4032.00

### Diary · Lumenforge

Table `b0204_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Spare Parts Inventory diary 1 · Clara Moreau Lumenforge · Lumenforge · 3971.00
- Spare Parts Inventory diary 2 · Soren Costa Lumenforge · Lumenforge · 3995.00
- Spare Parts Inventory diary 3 · Petra Moreau Lumenforge · Lumenforge · 4019.00
- Spare Parts Inventory diary 4 · Nolan Costa Lumenforge · Lumenforge · 4043.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Lumenforge | manager@spare-parts-inventory.test | password | Money, crew, and suppliers |
| Jonas Costa Lumenforge | staff@spare-parts-inventory.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Spare Parts Inventory**. The first sample already there is “Spare Parts Inventory record 1 · Elena Moreau Lumenforge · Lumenforge”.
3. The lead checks **Money · Lumenforge** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Spare Parts Inventory**.
5. The day closes with a line on **Diary · Lumenforge**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenforge uses it for the desk assistant: draft a reply, summarize **Diary · Lumenforge**, or turn a manufacturing note into a customer message in the language of Netherlands.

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

Lumenforge uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `LUME-0204`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Spare Parts Inventory stay readable in the local script. A post, a knowledge article, or a record title from **Spare Parts Inventory** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenforge in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

