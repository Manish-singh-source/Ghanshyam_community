# Technofra Community Website — Ghanshyam Enclave (v1)

Built from `PRD.md` and the screen designs in `reference/`.
Plain PHP 8.1+ and MySQL/MariaDB. No Composer and no third-party libraries.

## Run locally (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. Create your settings file by copying the template:
   ```
   copy config\config.example.php config\config.php      # Windows (cmd / PowerShell)
   cp config/config.example.php config/config.php          # Git Bash / Linux / macOS
   ```
   Then check the database login in `config/config.php`. `config.php` is not in Git because it holds passwords;
   `config.example.php` is the template that is. On a live server also set `app_url`, turn `debug` off and turn mail on.
3. In `D:\xampp\php\php.ini`, enable GD by changing `;extension=gd` to `extension=gd`, then restart Apache.
   GD is needed to resize and compress uploaded images and to make PNG QR codes and captchas.
   Without GD the site still works: QR codes and captchas are SVG, and images are saved as uploaded.
4. Install the database, using the **same PHP that Apache uses**:
   ```
   D:\xampp\php\php.exe database\install.php          # empty site
   D:\xampp\php\php.exe database\install.php --demo   # + 3 sample live listings
   ```
   The installer prints the first admin's email and password. Change the password in **Admin › Settings › Admin users** (open `/admin/settings`; it is not in the side menu).
5. Open http://localhost/Ghanshyam/ and http://localhost/Ghanshyam/admin

Settings such as database, base URL, mail, upload limits and rate limits are in `config/config.php` (made from `config/config.example.php`).

## Folder structure

```
Ghanshyam/
├── .htaccess                 Sends every request into public/ (nothing else is web-reachable)
├── config/config.php         DB, app_url, mail, upload limits, rate limits (not in Git)
├── config/config.example.php Template for config.php (in Git, no passwords)
├── app/
│   ├── bootstrap.php         Config, autoloader (App\ → app/), session, security headers
│   ├── routes.php            All URLs → controller methods
│   ├── Core/                 Router, helpers (db, csrf, rate limit, csv…), view helpers (icons, form), static data
│   ├── Controllers/          Home, Card (F1), Business (F2), Directory (F3), Page (footer pages)
│   │   └── Admin/            Auth (A1), Dashboard (A2), Cards (A3), Requests (A4), Listings (A5),
│   │                         Searches (A6), Settings (A8), Activity (audit log)
│   ├── Models/               Card, Business, Category, SearchLog (validation + queries)
│   ├── Services/             QrCode (own encoder), Captcha (GD/SVG), Mailer (email/SMS), Uploader
│   └── Views/                layouts/, home/, cards/, businesses/, directory/, pages/, partials/, admin/
├── public/                   Web root: index.php, assets/ (css, js, img), uploads/ (no script execution)
├── storage/                  proofs/ (private business proofs), logs/ (mail.log, sms.log) — never served
└── database/                 schema.sql, install.php
```

## URLs

| Public | |
|---|---|
| `/` | Homepage (H1–H8) |
| `/get-card` → `/card-created/<link>` | Feature 1 form → success screen (link, Copy, QR, WhatsApp, 2 checkboxes) |
| `/card/<link>` | Public card: Call, WhatsApp, Email, Directions, Save Contact (vCard), Share |
| `/list-business` → `/list-business/thanks` | Feature 2 form → "under review" |
| `/directory`, `/business/<name>` | Feature 3 search (Live only, 12 per page) and details |
| `/privacy-policy`, `/terms` | Footer pages |
| `/sitemap.xml`, `/robots.txt` | SEO |

Admin: `/admin` (login, dashboard, review queue, listings, cards, checkbox requests, search activity, settings, activity log).

## How the PRD rules are covered

- **Card is live instantly.** The card link is filled from the name, can be edited, and is checked for uniqueness as you type. Preview is optional. The two success-screen checkboxes only save the choice.
- **Listings need approval.** The status flow is Pending → Live, or Pending → Rejected → Pending after a resubmit; admins can also Suspend. Rejection needs a reason and notifies the owner by email and/or SMS. The message carries a private link to fix and resubmit, so no login is needed.
- **Search.** Every search is logged with keyword, category, city, result count and date. The admin report shows top searches and searches with no results.
- **Audit.** Every approve, reject, edit, delete and suspend is logged with the admin's name and the time.
- **Security**
  - CSRF tokens on all forms.
  - Captcha, honeypot and per-IP rate limits on all public forms.
  - Prepared statements for all database queries.
  - Hashed admin passwords and a login rate limit.
  - File type and size checks, with images re-encoded on upload.
  - Proofs are stored outside the web root and served only to admins.
  - CSV exports are protected against spreadsheet formula injection.
- **Email and SMS.** While `mail.enabled` is `false`, emails go to `storage/logs/mail.log`. SMS always goes to `sms.log` until a gateway is added in `app/Services/Mailer.php::sms()`.

## Before going live

- Set `app_url` to the real HTTPS URL, set `debug` to `false`, and use real DB credentials and mail settings in `config/config.php`.
- Point the domain's document root at the project folder; the root `.htaccess` sends traffic to `public/`. Or point it straight at `public/`.
- Make sure GD is enabled.
- Set up daily backups of the database, `public/uploads/` and `storage/proofs/`.
- Submit `/sitemap.xml` to Google Search Console.
- Delete the demo listings (their names end with "(Demo)").

## Open questions from the PRD (not decided in code)

- Whether the card is free for everyone. Right now it is open to all.
- How admins follow up on Physical card requests. The admin list has Call, WhatsApp and Email links, and a "followed up" mark.
- The first category list. A starter list is seeded and can be edited in Settings.
- Multiple cards per person and editing a card without a login. Right now there is no limit, and only admins can edit cards.
- Which business proof documents are accepted. Any PDF, JPG or PNG up to 5 MB is allowed, and the proof is optional.
