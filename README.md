# SECGROW® Wealth website and admin panel

One project holds both the public website and the admin panel. The admin panel is reached only at `/admin`.

- Language: PHP 8.3, no framework
- Hosting: Vercel, through the community PHP runtime `vercel-php` (not an official Vercel runtime)
- Data: a Postgres database (Supabase). Page text, settings, enquiries, sign-in sessions, photographs and commission PDFs are all kept in the database, because Vercel has no writable disk.

## Folders

| Path | What it holds |
| --- | --- |
| `api/index.php` | The single entry point. Every address, including `/admin`, runs through it. |
| `app/` | Website code: pages (`views/`), admin panel (`admin.php`), enquiry form, call slots, email, first-run content (`seed.php`). Never served directly. |
| `public/assets/` | Stylesheets, scripts, fonts and stock images, served as static files. |
| `vercel.json` | Vercel settings: PHP runtime, Mumbai region, routing. |

## Deploy on Vercel

1. **Create the database.** In Supabase, create a project in the Mumbai region. Open Connect, choose "Transaction pooler", and copy the connection string (it starts with `postgresql://` and uses port 6543). Put the database password into it.
2. **Import the repository.** In Vercel, choose Add New, Project, and import `aichidroopjain/SecGrow`. Keep the framework preset as "Other". Leave the build and output settings empty.
3. **Add two settings** under Environment Variables before deploying:
   - `DATABASE_URL`: the connection string from step 1.
   - `ADMIN_SETUP_KEY`: any long secret phrase of your choice. It is asked once, when the first administrator is created, so that a stranger cannot create that account.
4. **Deploy.** The first visit creates the tables and loads the starting content.
5. **Create the first administrator** at `/admin`, using the setup key.
6. **Add the domain** (for example `wealth.secgrow.com`) under Vercel, Settings, Domains. Then set the same address in admin under Company and settings, Site switches.
7. **Email.** In admin, open Company and settings, Email sending (Google Workspace), follow the steps on that screen and press "Send a test email".

If the Supabase project was added through the Vercel Marketplace, Vercel sets `POSTGRES_URL` by itself and `DATABASE_URL` is not needed.

## Good to know

- Public pages are kept by Vercel's network for up to one minute, so a change saved in admin can take up to a minute to appear on the website.
- Upload limits: photographs up to 3 MB, commission PDFs up to 4 MB. Vercel does not accept larger uploads.
- Admin, Download backup gives one JSON file with all content, enquiries and uploaded files. It also contains the email app password, so keep it private.
- Row level security is switched on for every table, with no policies. Supabase's public Data API therefore cannot read or change anything. The website connects as the table owner.
- All times are India time.

## Run on your own computer

```
php -S 127.0.0.1:8080 -t public api/index.php
```

Without `DATABASE_URL`, the site uses a local SQLite file in `data/` (not committed). To test against Postgres, set `DATABASE_URL` first.

## Compliance notes

The site carries the AMFI and APMI registration lines, the distributor disclosure and the standard risk lines on every page, shows no tracking or analytics scripts, and keeps all regulatory text editable in admin. See admin, Dashboard, "Before launch" for the checklist of items to confirm.
