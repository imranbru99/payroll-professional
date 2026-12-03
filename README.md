# Velvetgate

Paris is where Velvetgate put Payroll Professional. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Velvetgate](docs/screenshots/dashboard.svg)

Payroll Professional is the professional services desk Velvetgate runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetgate
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0614`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetgate and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 714 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetgate uses Payroll Professional to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0614`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetgate only.

## Books

### Payroll Professional

Table `b0614_record`.

- **Pay period** (`pay_period`, string)
- **Worker** (`worker_name`, string)
- **Deductions** (`deduction_amt`, decimal)
- **Opened** (`opened_on`, date)
- **Balance** (`balance_due`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Payroll Professional record 1 · Elena Moreau Velvetgate · Velvetgate · 2106.00
- Payroll Professional record 2 · Jonas Costa Velvetgate · Velvetgate · 2130.00
- Payroll Professional record 3 · Ines Moreau Velvetgate · Velvetgate · 2154.00
- Payroll Professional record 4 · Hugo Costa Velvetgate · Velvetgate · 2178.00

### Accounts · Payroll Professional

Table `b0614_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Priority** (`priority_band`, select)
- **Quantity** (`quantity_count`, int)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Payroll Professional party 1 · Greta Moreau Velvetgate · Velvetgate · 2117.00
- Payroll Professional party 2 · Luca Costa Velvetgate · Velvetgate · 2141.00
- Payroll Professional party 3 · Freya Moreau Velvetgate · Velvetgate · 2165.00
- Payroll Professional party 4 · Mateo Costa Velvetgate · Velvetgate · 2189.00

### Money · Velvetgate

Table `b0614_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Payroll Professional cash 1 · Clara Moreau Velvetgate · Velvetgate · 2128.00
- Payroll Professional cash 2 · Soren Costa Velvetgate · Velvetgate · 2152.00
- Payroll Professional cash 3 · Petra Moreau Velvetgate · Velvetgate · 2176.00
- Payroll Professional cash 4 · Nolan Costa Velvetgate · Velvetgate · 2200.00

### Crew · Paris

Table `b0614_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Payroll Professional crew 1 · Elena Moreau Velvetgate · Velvetgate · 2139.00
- Payroll Professional crew 2 · Jonas Costa Velvetgate · Velvetgate · 2163.00
- Payroll Professional crew 3 · Ines Moreau Velvetgate · Velvetgate · 2187.00
- Payroll Professional crew 4 · Hugo Costa Velvetgate · Velvetgate · 2211.00

### Suppliers · Payroll Professional

Table `b0614_supply`.

- **Supplier** (`supplier_name`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Payroll Professional supply 1 · Greta Moreau Velvetgate · Velvetgate · 2150.00
- Payroll Professional supply 2 · Luca Costa Velvetgate · Velvetgate · 2174.00
- Payroll Professional supply 3 · Freya Moreau Velvetgate · Velvetgate · 2198.00
- Payroll Professional supply 4 · Mateo Costa Velvetgate · Velvetgate · 2222.00

### Diary · Velvetgate

Table `b0614_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Payroll Professional diary 1 · Clara Moreau Velvetgate · Velvetgate · 2161.00
- Payroll Professional diary 2 · Soren Costa Velvetgate · Velvetgate · 2185.00
- Payroll Professional diary 3 · Petra Moreau Velvetgate · Velvetgate · 2209.00
- Payroll Professional diary 4 · Nolan Costa Velvetgate · Velvetgate · 2233.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetgate Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Velvetgate | manager@payroll-professional.test | password | Money, crew, and suppliers |
| Jonas Costa Velvetgate | staff@payroll-professional.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payroll Professional**. The first sample already there is “Payroll Professional record 1 · Elena Moreau Velvetgate · Velvetgate”.
3. The lead checks **Money · Velvetgate** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Payroll Professional**.
5. The day closes with a line on **Diary · Velvetgate**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetgate uses it for the desk assistant: draft a reply, summarize **Diary · Velvetgate**, or turn a professional services note into a customer message in the language of France.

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

Velvetgate uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `VELV-0614`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payroll Professional stay readable in the local script. A post, a knowledge article, or a record title from **Payroll Professional** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetgate in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

