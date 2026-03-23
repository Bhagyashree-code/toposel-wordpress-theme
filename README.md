# Toposel Shop — WordPress Theme

A dynamic, mobile-first e-commerce homepage theme built for the **Toposel Web Developer Assignment**.  
All homepage content is managed entirely through the WordPress admin — no code edits needed.

---

## ✅ Features

| Section | CMS Editable |
|---|---|
| Announcement Bar | ✔ Text + optional link |
| Header Logo | ✔ Upload image or use text fallback |
| Hero Banner | ✔ Image, heading, subheading, button text & URL |
| Hero Stats | ✔ Repeater (add/remove stat badges) |
| Brand Logos Bar | ✔ Repeater (add/remove brands with optional logo images) |
| New Arrivals | ✔ Select WooCommerce category, count, view-all link |

---

## 🛠 Requirements

- **PHP** 7.4+
- **WordPress** 6.0+
- **WooCommerce** (free plugin)
- **Advanced Custom Fields (ACF)** — free version from wordpress.org

---

## 🚀 Local Setup

### 1. Install a local server
Choose one:
- [Local WP](https://localwp.com/) ← recommended, easiest
- [XAMPP](https://www.apachefriends.org/)
- [MAMP](https://www.mamp.info/)

### 2. Create a WordPress site
Follow your chosen tool's wizard to create a new WordPress site.

### 3. Install required plugins
In **WordPress Admin → Plugins → Add New**, search and install:
1. **Advanced Custom Fields** (by WP Engine) — free
2. **WooCommerce** (by Automattic) — free

Activate both plugins.

### 4. Install the theme
Copy the `toposel-theme` folder into:
```
wp-content/themes/toposel-theme/
```
Then go to **Appearance → Themes** and activate **Toposel Shop**.

### 5. Set a static front page
1. Go to **Settings → Reading**
2. Choose **"A static page"**
3. For **"Front page"**, select any page (create one called "Home" if needed)
4. Save changes

### 6. Configure homepage content
Go to **Appearance → Homepage Settings** in the admin sidebar.

You'll see sections for:
- **Announcement Bar** — edit your promo text
- **Header** — upload your logo
- **Hero Banner** — upload background image, edit text/button
- **Brand Logos** — add/remove brand logos (image or text)
- **New Arrivals Section** — select a WooCommerce product category

### 7. Add products in WooCommerce
1. Go to **Products → Add New**
2. Add product name, images, price, and assign to a category
3. The homepage will automatically pull from your selected category

---

## 📁 File Structure

```
toposel-theme/
├── style.css                   # Theme header + all CSS
├── functions.php               # Theme setup, ACF registration, helpers
├── index.php                   # Fallback template
├── front-page.php              # Homepage template
├── header.php                  # Announcement bar + sticky header
├── footer.php                  # Closing tags + wp_footer()
├── template-parts/
│   ├── hero-banner.php         # Hero section
│   ├── brand-logos.php         # Brand logos bar
│   └── new-arrivals.php        # Product cards grid
└── assets/
    ├── css/                    # (additional CSS if needed)
    └── js/
        └── main.js             # Minimal JS
```

---

## 🎨 Design Notes

- Mobile-first layout, max-width **390px**, centered on desktop with shadow
- Typography: **Barlow** (Google Fonts) — matches the Figma design's bold uppercase style
- No hardcoded text or images anywhere in templates
- All template parts check for ACF activation and fail gracefully
- WooCommerce product data (price, image, rating) comes directly from product entries

---

## 📹 Screen Recording Guide

For your submission video, cover:
1. **Frontend scroll** — scroll through the full mobile homepage
2. **Announcement bar** — show editing text in admin, save, refresh
3. **Hero section** — change image/heading/button, save, refresh
4. **Brand logos** — add a new brand, remove one, save, refresh
5. **New Arrivals** — switch the product category, show products update
6. **Code walkthrough** — briefly show `functions.php` ACF registration and a template part

---

## 📤 Submission

- Upload to **GitHub** as a public repo
- Share the repo URL + your Loom/Drive screen recording in the submission form
