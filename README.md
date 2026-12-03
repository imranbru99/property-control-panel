# Grovetable

Property Control Panel is the operating desk Grovetable uses in Rome for real estate work: customers, stock, money, and the people on the portfolio.

![Dashboard of Grovetable](docs/screenshots/dashboard.svg)

Property Control Panel is the real estate desk Grovetable runs in Rome, Italy. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 22%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Grovetable
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0433`
- Three roles: owner, lead, and floor
- Sample rows that name Grovetable and are not the rows of another app
- Chat on the public site
- Italy profile: EUR, IVA 22%, timezone Europe/Rome, locale it_IT, address 533 Via del Corso
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Grovetable uses Property Control Panel to keep the day's work in Rome: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0433`

This copy is seeded for Italy (EUR, IVA 22%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Grovetable only.

## Books

### Property Control Panel

Table `b0433_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Keys ready** (`keys_ready`, bool)
- **Agent** (`agent_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Property Control Panel record 1 · Elena Keller Grovetable · Grovetable · 3467.00
- Property Control Panel record 2 · Jonas Lind Grovetable · Grovetable · 3491.00
- Property Control Panel record 3 · Ines Keller Grovetable · Grovetable · 3515.00
- Property Control Panel record 4 · Hugo Lind Grovetable · Grovetable · 3539.00

### Accounts · Property Control Panel

Table `b0433_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Property Control Panel party 1 · Greta Keller Grovetable · Grovetable · 3478.00
- Property Control Panel party 2 · Luca Lind Grovetable · Grovetable · 3502.00
- Property Control Panel party 3 · Freya Keller Grovetable · Grovetable · 3526.00
- Property Control Panel party 4 · Mateo Lind Grovetable · Grovetable · 3550.00

### Money · Grovetable

Table `b0433_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Property Control Panel cash 1 · Clara Keller Grovetable · Grovetable · 3489.00
- Property Control Panel cash 2 · Soren Lind Grovetable · Grovetable · 3513.00
- Property Control Panel cash 3 · Petra Keller Grovetable · Grovetable · 3537.00
- Property Control Panel cash 4 · Nolan Lind Grovetable · Grovetable · 3561.00

### Crew · Rome

Table `b0433_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Property Control Panel crew 1 · Elena Keller Grovetable · Grovetable · 3500.00
- Property Control Panel crew 2 · Jonas Lind Grovetable · Grovetable · 3524.00
- Property Control Panel crew 3 · Ines Keller Grovetable · Grovetable · 3548.00
- Property Control Panel crew 4 · Hugo Lind Grovetable · Grovetable · 3572.00

### Suppliers · Property Control Panel

Table `b0433_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Property Control Panel supply 1 · Greta Keller Grovetable · Grovetable · 3511.00
- Property Control Panel supply 2 · Luca Lind Grovetable · Grovetable · 3535.00
- Property Control Panel supply 3 · Freya Keller Grovetable · Grovetable · 3559.00
- Property Control Panel supply 4 · Mateo Lind Grovetable · Grovetable · 3583.00

### Diary · Grovetable

Table `b0433_diary`.

- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Property Control Panel diary 1 · Clara Keller Grovetable · Grovetable · 3522.00
- Property Control Panel diary 2 · Soren Lind Grovetable · Grovetable · 3546.00
- Property Control Panel diary 3 · Petra Keller Grovetable · Grovetable · 3570.00
- Property Control Panel diary 4 · Nolan Lind Grovetable · Grovetable · 3594.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Grovetable Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Grovetable | manager@property-control-panel.test | password | Money, crew, and suppliers |
| Jonas Lind Grovetable | staff@property-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Property Control Panel**. The first sample already there is “Property Control Panel record 1 · Elena Keller Grovetable · Grovetable”.
3. The lead checks **Money · Grovetable** and marks what was paid.
4. Crew changes go on **Crew · Rome**. Supplier changes go on **Suppliers · Property Control Panel**.
5. The day closes with a line on **Diary · Grovetable**.
6. Settings is where the owner changes the logo, the Italy tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Grovetable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Grovetable uses it for the desk assistant: draft a reply, summarize **Diary · Grovetable**, or turn a real estate note into a customer message in the language of Italy.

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

Grovetable uses it when a EUR document has to print in the script Rome actually uses. An invoice prefix `GROV-0433`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Property Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Property Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Grovetable in Rome
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Italy and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

