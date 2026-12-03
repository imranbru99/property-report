# Metrotable

Metrotable keeps Property Report on one screen so a real estate team in Colombo can see jobs, stock, and cash together.

![Dashboard of Metrotable](docs/screenshots/dashboard.svg)

Property Report is the real estate desk Metrotable runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Metrotable
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `METR-0419`
- Three roles: owner, lead, and floor
- Sample rows that name Metrotable and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 519 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Metrotable uses Property Report to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `METR-0419`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Metrotable only.

## Books

### Property Report

Table `b0419_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Property state** (`property_state`, select)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Property Report record 1 · Amina Begum Metrotable · Metrotable · 3201.00
- Property Report record 2 · Yusuf Islam Metrotable · Metrotable · 3225.00
- Property Report record 3 · Noor Begum Metrotable · Metrotable · 3249.00
- Property Report record 4 · Farid Islam Metrotable · Metrotable · 3273.00

### Accounts · Property Report

Table `b0419_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Property Report party 1 · Hana Begum Metrotable · Metrotable · 3212.00
- Property Report party 2 · Imran Islam Metrotable · Metrotable · 3236.00
- Property Report party 3 · Sadia Begum Metrotable · Metrotable · 3260.00
- Property Report party 4 · Rahim Islam Metrotable · Metrotable · 3284.00

### Money · Metrotable

Table `b0419_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Property Report cash 1 · Lamia Begum Metrotable · Metrotable · 3223.00
- Property Report cash 2 · Kabir Islam Metrotable · Metrotable · 3247.00
- Property Report cash 3 · Nusrat Begum Metrotable · Metrotable · 3271.00
- Property Report cash 4 · Tariq Islam Metrotable · Metrotable · 3295.00

### Crew · Colombo

Table `b0419_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Property Report crew 1 · Amina Begum Metrotable · Metrotable · 3234.00
- Property Report crew 2 · Yusuf Islam Metrotable · Metrotable · 3258.00
- Property Report crew 3 · Noor Begum Metrotable · Metrotable · 3282.00
- Property Report crew 4 · Farid Islam Metrotable · Metrotable · 3306.00

### Suppliers · Property Report

Table `b0419_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Property Report supply 1 · Hana Begum Metrotable · Metrotable · 3245.00
- Property Report supply 2 · Imran Islam Metrotable · Metrotable · 3269.00
- Property Report supply 3 · Sadia Begum Metrotable · Metrotable · 3293.00
- Property Report supply 4 · Rahim Islam Metrotable · Metrotable · 3317.00

### Diary · Metrotable

Table `b0419_diary`.

- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Property Report diary 1 · Lamia Begum Metrotable · Metrotable · 3256.00
- Property Report diary 2 · Kabir Islam Metrotable · Metrotable · 3280.00
- Property Report diary 3 · Nusrat Begum Metrotable · Metrotable · 3304.00
- Property Report diary 4 · Tariq Islam Metrotable · Metrotable · 3328.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Metrotable Owner | admin@example.com | password | Every book, settings, and users |
| Amina Begum Metrotable | manager@property-report.test | password | Money, crew, and suppliers |
| Yusuf Islam Metrotable | staff@property-report.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Property Report**. The first sample already there is “Property Report record 1 · Amina Begum Metrotable · Metrotable”.
3. The lead checks **Money · Metrotable** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Property Report**.
5. The day closes with a line on **Diary · Metrotable**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Metrotable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Metrotable uses it for the desk assistant: draft a reply, summarize **Diary · Metrotable**, or turn a real estate note into a customer message in the language of Sri Lanka.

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

Metrotable uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `METR-0419`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Property Report stay readable in the local script. A post, a knowledge article, or a record title from **Property Report** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Metrotable in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

