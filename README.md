# Rivertable

Rivertable keeps Invoice Property on one screen so a real estate team in Hanoi can see jobs, stock, and cash together.

![Dashboard of Rivertable](docs/screenshots/dashboard.svg)

Invoice Property is the real estate desk Rivertable runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Rivertable
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0411`
- Three roles: owner, lead, and floor
- Sample rows that name Rivertable and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 511 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Rivertable uses Invoice Property to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0411`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Rivertable only.

## Books

### Invoice Property

Table `b0411_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Units** (`unit_count`, int)
- **Available** (`available_on`, date)
- **Priority** (`priority_band`, select)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Invoice Property record 1 · Hana Sato Rivertable · Rivertable · 3049.00
- Invoice Property record 2 · Kenji Suzuki Rivertable · Rivertable · 3073.00
- Invoice Property record 3 · Mei Sato Rivertable · Rivertable · 3097.00
- Invoice Property record 4 · Sora Suzuki Rivertable · Rivertable · 3121.00

### Accounts · Invoice Property

Table `b0411_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Invoice Property party 1 · Minh Sato Rivertable · Rivertable · 3060.00
- Invoice Property party 2 · Aya Suzuki Rivertable · Rivertable · 3084.00
- Invoice Property party 3 · Wei Sato Rivertable · Rivertable · 3108.00
- Invoice Property party 4 · Haruto Suzuki Rivertable · Rivertable · 3132.00

### Money · Rivertable

Table `b0411_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Invoice Property cash 1 · Linh Sato Rivertable · Rivertable · 3071.00
- Invoice Property cash 2 · Jiwoo Suzuki Rivertable · Rivertable · 3095.00
- Invoice Property cash 3 · An Sato Rivertable · Rivertable · 3119.00
- Invoice Property cash 4 · Riku Suzuki Rivertable · Rivertable · 3143.00

### Crew · Hanoi

Table `b0411_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Invoice Property crew 1 · Hana Sato Rivertable · Rivertable · 3082.00
- Invoice Property crew 2 · Kenji Suzuki Rivertable · Rivertable · 3106.00
- Invoice Property crew 3 · Mei Sato Rivertable · Rivertable · 3130.00
- Invoice Property crew 4 · Sora Suzuki Rivertable · Rivertable · 3154.00

### Suppliers · Invoice Property

Table `b0411_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Last cost** (`last_cost`, decimal)

Sample rows already loaded:

- Invoice Property supply 1 · Minh Sato Rivertable · Rivertable · 3093.00
- Invoice Property supply 2 · Aya Suzuki Rivertable · Rivertable · 3117.00
- Invoice Property supply 3 · Wei Sato Rivertable · Rivertable · 3141.00
- Invoice Property supply 4 · Haruto Suzuki Rivertable · Rivertable · 3165.00

### Diary · Rivertable

Table `b0411_diary`.

- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Invoice Property diary 1 · Linh Sato Rivertable · Rivertable · 3104.00
- Invoice Property diary 2 · Jiwoo Suzuki Rivertable · Rivertable · 3128.00
- Invoice Property diary 3 · An Sato Rivertable · Rivertable · 3152.00
- Invoice Property diary 4 · Riku Suzuki Rivertable · Rivertable · 3176.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Rivertable Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Rivertable | manager@invoice-property.test | password | Money, crew, and suppliers |
| Kenji Suzuki Rivertable | staff@invoice-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Property**. The first sample already there is “Invoice Property record 1 · Hana Sato Rivertable · Rivertable”.
3. The lead checks **Money · Rivertable** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Invoice Property**.
5. The day closes with a line on **Diary · Rivertable**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Rivertable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Rivertable uses it for the desk assistant: draft a reply, summarize **Diary · Rivertable**, or turn a real estate note into a customer message in the language of Vietnam.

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

Rivertable uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `RIVE-0411`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Property stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Rivertable in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

