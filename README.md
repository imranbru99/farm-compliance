# Quietpost

Quietpost keeps Farm Compliance on one screen so a agriculture team in Sao Paulo can see jobs, stock, and cash together.

![Dashboard of Quietpost](docs/screenshots/dashboard.svg)

Farm Compliance is the agriculture desk Quietpost runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietpost
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0515`
- Three roles: owner, lead, and floor
- Sample rows that name Quietpost and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 615 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietpost uses Farm Compliance to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0515`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietpost only.

## Books

### Farm Compliance

Table `b0515_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Next due** (`next_due`, date)
- **Opened** (`opened_on`, date)
- **Window start** (`window_start`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Farm Compliance record 1 · Mateo Duarte Quietpost · Quietpost · 225.00
- Farm Compliance record 2 · Sofia Cunha Quietpost · Quietpost · 249.00
- Farm Compliance record 3 · Camila Duarte Quietpost · Quietpost · 273.00
- Farm Compliance record 4 · Andre Cunha Quietpost · Quietpost · 297.00

### Accounts · Farm Compliance

Table `b0515_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Farm Compliance party 1 · Lucia Duarte Quietpost · Quietpost · 236.00
- Farm Compliance party 2 · Diego Cunha Quietpost · Quietpost · 260.00
- Farm Compliance party 3 · Valentina Duarte Quietpost · Quietpost · 284.00
- Farm Compliance party 4 · Noah Cunha Quietpost · Quietpost · 308.00

### Money · Quietpost

Table `b0515_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Farm Compliance cash 1 · Isabella Duarte Quietpost · Quietpost · 247.00
- Farm Compliance cash 2 · Leo Cunha Quietpost · Quietpost · 271.00
- Farm Compliance cash 3 · Maya Duarte Quietpost · Quietpost · 295.00
- Farm Compliance cash 4 · Owen Cunha Quietpost · Quietpost · 319.00

### Crew · Sao Paulo

Table `b0515_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Farm Compliance crew 1 · Mateo Duarte Quietpost · Quietpost · 258.00
- Farm Compliance crew 2 · Sofia Cunha Quietpost · Quietpost · 282.00
- Farm Compliance crew 3 · Camila Duarte Quietpost · Quietpost · 306.00
- Farm Compliance crew 4 · Andre Cunha Quietpost · Quietpost · 330.00

### Suppliers · Farm Compliance

Table `b0515_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Farm Compliance supply 1 · Lucia Duarte Quietpost · Quietpost · 269.00
- Farm Compliance supply 2 · Diego Cunha Quietpost · Quietpost · 293.00
- Farm Compliance supply 3 · Valentina Duarte Quietpost · Quietpost · 317.00
- Farm Compliance supply 4 · Noah Cunha Quietpost · Quietpost · 341.00

### Diary · Quietpost

Table `b0515_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Farm Compliance diary 1 · Isabella Duarte Quietpost · Quietpost · 280.00
- Farm Compliance diary 2 · Leo Cunha Quietpost · Quietpost · 304.00
- Farm Compliance diary 3 · Maya Duarte Quietpost · Quietpost · 328.00
- Farm Compliance diary 4 · Owen Cunha Quietpost · Quietpost · 352.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietpost Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Duarte Quietpost | manager@farm-compliance.test | password | Money, crew, and suppliers |
| Sofia Cunha Quietpost | staff@farm-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Compliance**. The first sample already there is “Farm Compliance record 1 · Mateo Duarte Quietpost · Quietpost”.
3. The lead checks **Money · Quietpost** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Farm Compliance**.
5. The day closes with a line on **Diary · Quietpost**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietpost uses it for the desk assistant: draft a reply, summarize **Diary · Quietpost**, or turn a agriculture note into a customer message in the language of Brazil.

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

Quietpost uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `QUIE-0515`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Farm Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietpost in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

