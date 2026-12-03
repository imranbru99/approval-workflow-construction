# Copperyard

Approval Workflow Construction is the operating desk Copperyard uses in Doha for construction work: customers, stock, money, and the people on the site.

![Dashboard of Copperyard](docs/screenshots/dashboard.svg)

Approval Workflow Construction is the construction desk Copperyard runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperyard
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0257`
- Three roles: owner, lead, and floor
- Sample rows that name Copperyard and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 357 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperyard uses Approval Workflow Construction to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0257`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperyard only.

## Books

### Approval Workflow Construction

Table `b0257_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Report date** (`report_on`, date)
- **Site note** (`site_note`, text)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Approval Workflow Construction record 1 · Omar Rahal Copperyard · Copperyard · 123.00
- Approval Workflow Construction record 2 · Layla Farouk Copperyard · Copperyard · 147.00
- Approval Workflow Construction record 3 · Hassan Rahal Copperyard · Copperyard · 171.00
- Approval Workflow Construction record 4 · Yara Farouk Copperyard · Copperyard · 195.00

### Accounts · Approval Workflow Construction

Table `b0257_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Approval Workflow Construction party 1 · Karim Rahal Copperyard · Copperyard · 134.00
- Approval Workflow Construction party 2 · Hiba Farouk Copperyard · Copperyard · 158.00
- Approval Workflow Construction party 3 · Samir Rahal Copperyard · Copperyard · 182.00
- Approval Workflow Construction party 4 · Dina Farouk Copperyard · Copperyard · 206.00

### Money · Copperyard

Table `b0257_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Approval Workflow Construction cash 1 · Rashid Rahal Copperyard · Copperyard · 145.00
- Approval Workflow Construction cash 2 · Salma Farouk Copperyard · Copperyard · 169.00
- Approval Workflow Construction cash 3 · Farid Rahal Copperyard · Copperyard · 193.00
- Approval Workflow Construction cash 4 · Amira Farouk Copperyard · Copperyard · 217.00

### Crew · Doha

Table `b0257_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Approval Workflow Construction crew 1 · Omar Rahal Copperyard · Copperyard · 156.00
- Approval Workflow Construction crew 2 · Layla Farouk Copperyard · Copperyard · 180.00
- Approval Workflow Construction crew 3 · Hassan Rahal Copperyard · Copperyard · 204.00
- Approval Workflow Construction crew 4 · Yara Farouk Copperyard · Copperyard · 228.00

### Suppliers · Approval Workflow Construction

Table `b0257_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Approval Workflow Construction supply 1 · Karim Rahal Copperyard · Copperyard · 167.00
- Approval Workflow Construction supply 2 · Hiba Farouk Copperyard · Copperyard · 191.00
- Approval Workflow Construction supply 3 · Samir Rahal Copperyard · Copperyard · 215.00
- Approval Workflow Construction supply 4 · Dina Farouk Copperyard · Copperyard · 239.00

### Diary · Copperyard

Table `b0257_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Approval Workflow Construction diary 1 · Rashid Rahal Copperyard · Copperyard · 178.00
- Approval Workflow Construction diary 2 · Salma Farouk Copperyard · Copperyard · 202.00
- Approval Workflow Construction diary 3 · Farid Rahal Copperyard · Copperyard · 226.00
- Approval Workflow Construction diary 4 · Amira Farouk Copperyard · Copperyard · 250.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperyard Owner | admin@example.com | password | Every book, settings, and users |
| Omar Rahal Copperyard | manager@approval-workflow-construction.test | password | Money, crew, and suppliers |
| Layla Farouk Copperyard | staff@approval-workflow-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Approval Workflow Construction**. The first sample already there is “Approval Workflow Construction record 1 · Omar Rahal Copperyard · Copperyard”.
3. The lead checks **Money · Copperyard** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Approval Workflow Construction**.
5. The day closes with a line on **Diary · Copperyard**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperyard uses it for the desk assistant: draft a reply, summarize **Diary · Copperyard**, or turn a construction note into a customer message in the language of Qatar.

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

Copperyard uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `COPP-0257`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Approval Workflow Construction stay readable in the local script. A post, a knowledge article, or a record title from **Approval Workflow Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperyard in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

