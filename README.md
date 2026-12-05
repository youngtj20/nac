# National Addressing Council — Website & CMS

A complete public website and content management system for the **National Addressing Council (NAC)** of Nigeria, built with **Laravel 12** and **MySQL**.

The information architecture and copy follow the attached **Website Structure Proposal.pdf** and the **Nigerian National Addressing Standard and Guidelines (July 2017)**. The visual system takes its cue from the **PEBEC** website — a white canvas, deep institutional green, mint accents, navy calls to action, bold Inter typography, organic line motifs and clean rounded cards — adapted into a distinct NAC identity.

> **Tagline:** One Nation. One Standard. Every Location Identifiable.

---

## Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 12 (PHP 8.2+) |
| Database | MySQL 8 / MariaDB 10.4+ |
| Frontend | Blade, Tailwind CSS 4, Vite 6, vanilla JavaScript |
| Typography | Inter (400–900) |
| Storage | Laravel public disk (`storage/app/public`) |

## What is implemented

### Public website

- **Homepage** following the proposed eight-section structure: hero, structural statistics, "Why national addressing matters" (six focus areas), About NAC, National Addressing Programme band, six programme areas, National coverage map, address verification, latest news, publications, stakeholder engagement and partners.
- **Institutional navigation** with grouped dropdowns for About, Mandate, Programmes, Addressing System, States & LGAs, Resources, News and Contact, plus Home via the crest and mobile menu and an Address Verification header call to action.
- **Dismissible announcement bar** for standards, consultations and major publications.
- **About NAC** with overview, vision, mission, history timeline, leadership, Council composition, Secretariat and institutional notes.
- **Council members** page with member photographs, positions, representing institutions and biographies, managed from the CMS Members module.
- **Our Mandate** with functions, policy framework, legal and institutional framework, and governance notes.
- **National Addressing System** with physical/electronic addressing, postcodes, the National Addressing Database, a delivery-flow diagram, rural/urban addressing and benefits.
- **Digital addressing** covering the database, GIS, interoperability, address verification and data governance.
- **Addressing standards** summary covering street naming, property numbering, address formats, change of address, rural/urban addressing and postcodes.
- **Six programme areas** aligned to the proposal, each with objectives, activities, approach and partners.
- **States & LGAs directory** with a real Nigeria map, status legend, filters, all 37 profiles and implementation reporting indicators.
- **Stakeholders and partnerships** page with five stakeholder categories and a partnership pathway.
- **Capacity building and public awareness** page.
- **News and media** with the proposed editorial categories, article pages and related stories.
- **Publications library** with the 2017 standard, policy, guidelines, technical guidance, reports and awareness materials.
- **Address verification pilot** searchable by digital address reference, street, area, LGA or state, with a clear pilot disclaimer.
- **FAQs** organised into Understanding National Addressing, Addressing Standards, Citizens and Businesses, and Government and Stakeholders.
- **Contact** form with organisation, enquiry category, subject and message fields; enquiries are stored in the CMS.
- **Search** across news, pages, programmes, publications and state profiles.
- Newsletter subscription, sitemap, robots route, custom 403/404 pages, accessible focus states and responsive layouts.

### Administration (`/admin`)

- Secure login with rate limiting, active-account checks and role enforcement.
- Dashboard with content counts, publishing chart, coverage summary, recent articles and messages.
- News articles with a rich-text editor, image uploads, categories, featured flag and scheduling.
- Categories, pages, programmes, **focus areas**, homepage slides and **state profiles**.
- Publications with PDF/DOC uploads; gallery, team, partners and FAQs.
- **Members** module with separate Leadership and Council member groups, profile photos and public pages.
- Member photos can be manually resized (width, height and quality), cropped to exact dimensions or fitted within them, and re-optimised from the member edit screen. Defaults: **1000 × 1250px**, quality **82**.
- Council member cards can be switched between **Compact (4 per row)**, **Standard (3 per row)** and **Large (2 per row)** from the Members module.
- **Digital address register** for the verification pilot.
- Contact inbox with organisation, enquiry category and read/unread state.
- Newsletter subscribers.
- Site settings including the announcement bar, contact details, homepage statistics, social links and newsletter copy.
- **Site content** editor covering public headings, descriptions, buttons, labels and page/section images — including the homepage, page headers, contact copy and address-verification copy.
- **Homepage section visibility** toggles to enable or disable each homepage section without deleting its content.
- **Navigation** editor for the primary header menu and dropdown submenus, including optional mobile labels, ordering, visibility and safe desktop item spacing (0–32px).
- **Administrator** and **Editor** roles. Editors manage content; only administrators can change settings or manage users.
- Profile and password management.

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`
- Composer 2
- MySQL 8 or MariaDB 10.4+
- Node.js 20+ and npm

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create the database:

```sql
CREATE DATABASE nac_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Set your database credentials in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nac_cms
DB_USERNAME=root
DB_PASSWORD=
```

Migrate, seed and link storage:

```bash
php artisan migrate --seed
php artisan storage:link
```

Install and build the frontend:

```bash
npm install
npm run build
```

Run the application:

```bash
php artisan serve
```

- Website: <http://localhost:8000>
- Administration: <http://localhost:8000/admin>

### XAMPP (Windows)

1. Start **Apache** and **MySQL** from the XAMPP control panel.
2. Use the default MySQL user `root` with an empty password, or update `.env`.
3. If `php` is not on your PATH, run `C:\xampp\php\php.exe artisan ...`.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@nac.gov.ng` | `Admin@12345` |
| Editor | `editor@nac.gov.ng` | `Editor@12345` |

Remove the demo credentials panel from `resources/views/admin/auth/login.blade.php` and change both passwords before publication.

## Content architecture

| Module | What it controls |
| --- | --- |
| Homepage slides | Hero eyebrow, headline, copy, image and calls to action. |
| Focus areas | The six "Why national addressing matters" cards. |
| News & articles | News, programme updates, state implementation updates, press releases, events and speeches. |
| Categories | News filters and labels. |
| Pages | About, mandate, National Addressing System, digital addressing, standards, stakeholders, capacity building, governance and policy pages. |
| Programmes | The six national programme areas. |
| States & LGAs | Coverage map, state profiles, committee status, implementation status and indicative LGA participation. |
| Digital address register | Pilot records used by the public verification lookup. |
| Publications | Standards, policies, guidelines, technical guidance, reports and awareness materials. |
| Gallery | Photos grouped into albums. |
| Team | Council and Secretariat profiles, including representing institution. |
| Partners | Institutions in the partner strip. |
| FAQs | Public questions grouped by category. |
| Messages | Contact inbox with enquiry categories and organisation details. |
| Subscribers | Newsletter audience. |
| Settings | Site identity, contact details, announcement bar, homepage statistics and social links. |
| Site content | All public section headings, descriptions, calls to action, contact copy, page-header content and images. |
| Navigation | Primary header menu and dropdown submenu items, links, ordering and visibility. |
| Users | Administrator and editor accounts. |

Uploads are stored on the `public` disk. Run `php artisan storage:link` after deployment.

### Production image uploads

If an image uploads but returns 404, or appears not to save, run the storage check on production:

```bash
php artisan storage:diagnose
```

It checks `APP_URL`, the public disk URL, `storage/app/public`, write permissions, `public/storage`, the upload limits and a live write test.

Common fixes:

```bash
# APP_URL must not end with a slash
APP_URL=https://your-domain.example

php artisan config:clear
php artisan cache:clear

php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan config:cache
```

Also ensure the web server follows symlinks (`FollowSymLinks` on Apache; do not enable `disable_symlinks` on Nginx) and that `storage/app/public` is on persistent storage if deployments use containers or release directories.

## National coverage map

- `public/images/nigeria-states-map.svg` is generated from the geoBoundaries **NGA ADM1** boundary dataset (GRID3, CC BY 4.0), simplified for web use.
- All 37 jurisdictions are seeded with capital, geopolitical zone, LGA totals, committee status and implementation status.
- The 774 Local Government Area total is accurate to the current administrative structure. Participating LGA figures and implementation statuses are **indicative demonstration data** and should be replaced with verified Secretariat figures through `/admin/states`.
- Map attribution appears on the coverage sections.

## Address verification pilot

- The public lookup is backed by 43 seeded pilot records across 10 states and the FCT.
- It is a **demonstration pilot**, not the official institutional verification service. The page carries this disclaimer.
- Records can be managed under **Digital address register** in the CMS.

## Reference material

- `Website Structure Proposal.pdf` — page-by-page structure, navigation, homepage sections, programmes, standards, states, stakeholder and design recommendations.
- *Nigerian National Addressing Standard and Guidelines* (July 2017) — foundational technical reference.
- PEBEC (pebec.gov.ng) — colour and interface design reference; branding and content are not copied.
- `nac_logo.png` — the supplied Council seal. Web-optimised versions are in `public/images/nac-logo.png`, with favicon assets in `public/favicon.ico` and `public/images/favicon-*.png`. It is used in the public header and footer, the CMS, the admin sign-in screen and the browser tab icon.

## Demo content notice

The following are illustrative placeholders created for this build and must be replaced or verified before publication:

- Leadership names, biographies, news items and event reports.
- State implementation statuses, participating LGA counts and implementation figures.
- Homepage structural statistics are accurate at the level of jurisdictions, LGAs, programme areas and the 2017 standard year; implementation indicators on the coverage page are explicitly marked as indicative.
- Photographs in `public/images/photos` are Unsplash placeholders; replace them with licensed institutional photography through **Site content**, **Pages**, **Programmes**, **Team**, **Partners**, **Gallery** or **Homepage slides**.
- Publication PDFs are generated summary documents; replace them with the approved official documents through the CMS.
- Contact email addresses and office address are placeholders.

## Testing

Tests use an in-memory SQLite database configured in `phpunit.xml`, so they never touch the development database.

```bash
php artisan test
```

Coverage includes the homepage, news articles, address lookup, contact submission, newsletter, sitemap/robots, admin authentication, role restrictions, state profiles, address-register management and the site-content editor.

## Production checklist

- Run `php artisan migrate --force` to create the navigation tables and seed the current menu structure.
- Set `APP_ENV=production`, `APP_DEBUG=false` and the correct `APP_URL`.
- Change both demo passwords and remove the demo credentials panel.
- Confirm current institutional arrangements, names and appointments with the Secretariat before publishing.
- Replace illustrative state data, news, photography and publication PDFs with approved content.
- Configure a real mailer for contact notifications (messages are stored in the database by default).
- Serve over HTTPS and enable secure session cookies.
- Run `php artisan storage:link`; ensure `storage` and `bootstrap/cache` are writable.
- Run `php artisan config:cache`, `route:cache` and `view:cache` during deployment.
- Schedule database and uploaded-file backups.
- Retain the geoBoundaries / GRID3 attribution for the map.

## License

Prepared for the National Addressing Council project. Laravel is open-source software under the MIT license.
#   n a c  
 