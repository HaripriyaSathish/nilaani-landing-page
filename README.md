# Nilaani Engineers Pvt Ltd — Landing Page

Single-page website for **Nilaani Engineers Pvt Ltd (NEPL)** with a full admin panel.

| Part      | Tech                                         | Folder      |
|-----------|----------------------------------------------|-------------|
| Website   | React 18 + Vite 5, framer-motion, lenis       | `frontend/` |
| API/Admin | Core PHP 8 (PDO), custom SMTP mailer          | `backend/`  |
| Database  | MySQL 8 (`nilaani_db`)                        | `database/` |

---

## 1. Prerequisites

- **PHP 8.1+** with `pdo_mysql`, `fileinfo`, `openssl`, `mbstring` (XAMPP PHP at `C:\xampp\php` works)
- **Node.js 18+** and npm
- **MySQL 8** (MySQL Workbench), root password `Root123$`

Check them:

```powershell
php -v
```

```powershell
node -v
```

> If `php` is not found, add `C:\xampp\php` to your PATH, or use `C:\xampp\php\php.exe` in place of `php` in the commands below.

---

## 2. Create the database (one time)

The SQL file creates the tables and default content inside the database you select. It does not create the database itself (shared hosting such as Hostinger does not allow that), so create it first.

**Option A — MySQL Workbench:** run `CREATE DATABASE nilaani_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`, double-click `nilaani_db` in the schema list to select it, then open `database/nilaani_db.sql` → click ⚡ *Execute*.

**Option B — terminal** (run from the project root):

```powershell
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS nilaani_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

```powershell
Get-Content database\nilaani_db.sql -Raw | mysql --default-character-set=utf8mb4 -u root -p nilaani_db
```

Enter `Root123$` when asked.

DB settings live in `backend/includes/config.php` (host `127.0.0.1`, db `nilaani_db`, user `root`, password `Root123$`).

---

## 3. Install frontend packages (one time)

```powershell
cd frontend
```

```powershell
npm install
```

---

## 4. Run the project (two terminals)

**Terminal 1 — PHP backend.** Run it from the **project root** (the folder that contains `backend` and `frontend`), **not** from inside `backend`. Otherwise PHP says *"Directory backend does not exist"*.

```powershell
cd "C:\Nilaani Engineers Landing page"
```

```powershell
php -S localhost:8000 -t backend backend/router.php
```

**Terminal 2 — React website** (from `frontend/`):

```powershell
npm run dev
```

Open:

| What        | URL                           |
|-------------|-------------------------------|
| Website     | http://localhost:5173         |
| Admin panel | http://localhost:5173/admin   |

**Admin login:** username `admin` · password `admin123` (change it under *Settings → Change Password*).

Vite forwards `/api`, `/media` and `/admin` to the PHP server on port 8000, so keep both terminals running.

---

## 5. Using the admin panel

- **Dashboard** — enquiry stats and recent enquiries.
- **Enquiries** — view, search, change status, add notes, reply by WhatsApp/Call/Email, export CSV.
- **Media Library** — upload and manage every image (stored in `backend/media/`).
- **Sections** — edit every section of the website: Hero, About (main + hover image), Services, Solar, Substation, Industries, Projects, How We Work, Gallery, Estimator, FAQ, Contact, Footer. Items can be added, edited, hidden, deleted and drag-reordered.
- **SEO** — page title, meta description, keywords, Open Graph.
- **SMTP** — email settings + "Send test email".
- **WhatsApp** — floating WhatsApp / call buttons, numbers, optional WhatsApp Cloud API alerts.

### Email (SMTP) setup

Enquiry emails are sent only after SMTP is filled in **with a password**:

1. Admin → *Settings → SMTP*.
2. For Gmail / Google Workspace: host `smtp.gmail.com`, port `587`, encryption `TLS`, username = the email, password = a **Google App Password** (Google Account → Security → 2-Step Verification → App passwords).
3. For a hosting mailbox (cPanel): use the host/port your provider gives (usually port `465` SSL).
4. Click **Send test email** to confirm.

Until SMTP is set, enquiries are still saved in the admin and the visitor is still sent to WhatsApp.

### WhatsApp

Every enquiry opens WhatsApp (click-to-chat) with the enquiry details for the number set in *Settings → WhatsApp*. Automatic server-side alerts need a WhatsApp Cloud API token and phone-number ID (optional).

---

## 6. Build for production

```powershell
cd frontend
```

```powershell
npm run build
```

This creates `frontend/dist/`.

> The website has **no built-in copy of the content**. All text and images come from the database through `/api/content.php`. If the database can't be reached, the site shows "Website content is unavailable right now" with a *Try again* button.

### Upload to hosting (Hostinger / cPanel / Apache)

`public_html/` must contain:

```
public_html/
├── index.html, assets/, robots.txt, sitemap.xml, .htaccess   ← contents of frontend/dist/
├── index.php   ← backend/index.php (sends index.html with the SEO block added)
├── api/        ← backend/api
├── admin/      ← backend/admin
├── includes/   ← backend/includes  (+ your config.local.php)
└── media/      ← backend/media     (all images)
```

`index.html` is kept minimal. The SEO tags, Google business data (`ld+json`) and no-JavaScript text are templates in `includes/seo/head.html` and `includes/seo/noscript.html`. `index.php` fills them from the admin panel each time the page is served: *SEO Settings* (title, description, keywords, canonical URL, share image), *Contact & Form* (phones, email, address), *Footer* (offices, region) and the *Services* list. Change those in admin and Google and WhatsApp/Facebook link previews follow. If the database is down, the page is sent with status 503 so search engines retry later.

> `.htaccess` files start with a dot and are easy to miss when uploading. Without the one in `public_html/`, `/admin` links and images can fail.

Then, on Hostinger:

1. **hPanel → Databases → MySQL Databases:** create a database and user. Note the full names (e.g. `u123456789_nilaani`) and the password.
2. **phpMyAdmin:** click that database on the left, then **Import** → `database/nilaani_db.sql`.
3. **File Manager:** upload everything into `public_html/` (upload a zip and choose *Extract* to keep the `.htaccess` files).
4. In `public_html/includes/`, copy `config.local.example.php` to **`config.local.php`** and fill in `DB_HOST` (`localhost`), `DB_NAME`, `DB_USER` and `DB_PASS`. This file is never overwritten when you upload a new version.
5. Make sure `media/` is writable (755).
6. Open `https://your-domain/api/content.php`. It should show JSON, not an error. Then open `https://your-domain/admin/`, log in and **change the admin password**.

To test the production build locally, run only the PHP server — it serves `frontend/dist` automatically:

```powershell
php -S localhost:8000 -t backend backend/router.php
```

then open http://localhost:8000.

---

## 7. Databases: local = MySQL, Render = Neon

| Where | Database | Images |
|-------|----------|--------|
| Your computer (localhost) | **always MySQL** `nilaani_db` | `backend/media/` folder |
| Render | **always Neon PostgreSQL** (`DATABASE_URL`) | `media_files` table in Neon |

The choice is automatic: Render sets `RENDER=true` on its servers. On your computer the site always uses MySQL, even if a `DATABASE_URL` variable exists. On Render the site refuses to start without `DATABASE_URL`.

### Copy all data + images from MySQL to Neon

Run from the project root. It **only reads** MySQL: the connection is read-only, so nothing in MySQL is changed.

```powershell
php -d extension=pdo_pgsql backend/install/migrate_to_neon.php "postgresql://USER:PASSWORD@HOST/neondb?sslmode=require"
```

- Copies the tables `admins`, `settings`, `section_items` and `enquiries`, plus every image in `backend/media/`, into Neon. It creates the Neon tables (`database/neon_schema.sql`) if needed.
- If Neon already has data, it stops. Add `--replace` to overwrite Neon with the current MySQL data:

```powershell
php -d extension=pdo_pgsql backend/install/migrate_to_neon.php "postgresql://USER:PASSWORD@HOST/neondb?sslmode=require" --replace
```

> ⚠️ `--replace` overwrites Neon, including enquiries received on the live site and edits made in the live admin. Use it only for the first copy, or when you really want the live site to match your local MySQL.

---

## 8. Deploy to Render (one web service = website + API + admin)

The `Dockerfile` builds the React site and runs it with the PHP API and admin on Apache, as one service. `render.yaml` describes the service.

**1. Put the project on GitHub** (from the project root, first time only):

```powershell
git init
```

```powershell
git add .
```

```powershell
git commit -m "Nilaani Engineers website"
```

Create an empty **private** repository on github.com, then:

```powershell
git remote add origin https://github.com/YOUR-USER/nilaani-engineers.git
```

```powershell
git branch -M main
```

```powershell
git push -u origin main
```

**2. Copy your data to Neon**: section 7 above (already done once).

**3. Create the service on Render**

1. https://dashboard.render.com → **New** → **Web Service** → connect GitHub → choose the repository.
2. **Language / Runtime:** `Docker` (Render finds the `Dockerfile`). Branch `main`, root directory empty.
3. **Region:** Singapore (closest to India). **Instance type:** Free or Starter.
4. **Environment Variables** → add:
   - `DATABASE_URL` = your Neon connection string (`postgresql://…neon.tech/neondb?sslmode=require`)
5. **Advanced → Health Check Path:** `/api/content.php`
6. Click **Create Web Service**. The first build takes about 3–5 minutes.

*(Or: **New → Blueprint** → choose the repository. It reads `render.yaml` and asks only for `DATABASE_URL`.)*

**4. Check it**

- Website: `https://<your-service>.onrender.com`
- Admin: `https://<your-service>.onrender.com/admin/` (same login as local; change the password)

**5. Custom domain (optional):** Render → service → **Settings → Custom Domains** → add `nilaaniengineers.com` and `www.nilaaniengineers.com`, then create the DNS records Render shows at your domain registrar. HTTPS is automatic.

**Updating the live site:** commit and push to GitHub (`git add .`, `git commit -m "…"`, `git push`). Render rebuilds automatically. Content edits made in the live admin are saved in Neon and survive every redeploy, and so do uploaded images.

> The Free plan sleeps after 15 minutes without visitors, and the first visit then takes about 30–50 s. Use the Starter plan for a business site.

---

## 9. Resetting the default content (developers)

All default content is in `backend/install/seed_data.php`. After editing it, regenerate the SQL file:

```powershell
php backend/install/build.php
```

Then re-import `database/nilaani_db.sql` (this **replaces** all content and enquiries).

---

## 10. Folder structure

```
backend/
  admin/       admin panel (PHP pages, assets/admin.css, assets/admin.js)
  api/         content.php (site content JSON), enquiry.php (form submit)
  includes/    config.php (+ config.local.php on the server), db.php, mailer.php, whatsapp.php, api.php
  install/     seed_data.php, build.php, custom_icons.php
  media/       all images (uploads go here)
  router.php   router for the PHP built-in server
database/
  nilaani_db.sql
frontend/
  public/      robots.txt, sitemap.xml, .htaccess
  src/
    components/  Navbar, Hero, About, Services, Works, Contact, Footer, ui
    lib/         content.jsx (data provider), api.js, icons.jsx
    data/        customIcons.json
    styles.css
  vite.config.js
```

---

## 11. Troubleshooting

| Problem | Fix |
|---------|-----|
| "Website content is unavailable right now" | The site can't reach the database. Open `/api/content.php`: locally, start the PHP server and import the DB; on Hostinger, check `includes/config.local.php`. |
| `#1044 Access denied` when importing in phpMyAdmin | Select your database on the left first, then Import. |
| `could not find driver` | Enable `extension=pdo_mysql` in `php.ini`. |
| `Access denied for user ...` | Locally: check `backend/includes/config.php`. On Hostinger: check `includes/config.local.php`. |
| Strange characters (`Ã¢â‚¬`) | Re-import with `--default-character-set=utf8mb4`. |
| Enquiry emails not arriving | Fill SMTP password in admin and use *Send test email*. |
| Port 5173 / 8000 in use | Close the other process, or run `npm run dev -- --port 5174`. |

---

Designed & developed by [Vetri IT Systems](https://vetriitsystems.com/).
