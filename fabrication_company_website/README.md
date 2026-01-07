Fabrication & Electrical Website

## Overview
A multi-page, responsive website for a fabrication and electrical contracting company. Includes Home, About, Services, Portfolio, and Contact pages with filled-in copy and example project details.

## Structure
- `index.html` – Home with hero, service highlights, portfolio preview, contact CTA
- `about.html` – Company story, process, and stats
- `services.html` – Detailed service offerings and delivery standards
- `portfolio.html` – Project showcase with example descriptions
- `partners.html` – Working partners page with contact form hook to backend
- `contact.html` – Contact info and inquiry form
- `css/style.css` – Global styling, layout, and responsive rules
- `js/script.js` – Navigation, smooth scroll, reveal effects, contact form demo
- `images/` – Put any local images here (pages currently use hosted images)

## How to Use
1. Open `index.html` in your browser, or serve the folder via XAMPP/Apache.
2. Replace contact info with your own (phone, email, address) in the HTML files.
3. Swap any hosted images with your own files:
   - Save images in `images/`
   - Update the `src` attributes in the HTML files to point to your images.
4. Adjust colors in `css/style.css` under the `:root` variables if desired.

## Notes
- Forms now post to PHP handlers and store data in MySQL. Configure credentials in `config.php` and import `database.sql` via phpMyAdmin.
- Navigation is linked across pages (no section anchors needed).
