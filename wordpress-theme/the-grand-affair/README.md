# Atelier Studio — WordPress Theme Guide (*The Grand Affair*)

A complete, client-customizable luxury event and wedding-planning WordPress theme built natively with WordPress templates, **Gutenberg Block Patterns**, **WordPress Customizer**, **Custom Post Types**, and an interactive **Three.js 360° Venue Experience**.

Every business name, logo, palette, font pairing, homepage section, service tier, gallery item, contact detail, enquiry form field, and 360° theme can be customized through **WordPress Admin** without touching PHP, CSS, or JavaScript code.

---

## 1. Installing & Activating the Theme

1. Log into your WordPress Admin dashboard (`/wp-admin`).
2. Go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Click **Choose File**, select `the-grand-affair.zip`, and click **Install Now**.
4. Once uploaded, click **Activate**.

> **Note:** WordPress 6.4+ and PHP 8.0+ are recommended. Because this theme bundles high-resolution editorial photography, 360° panoramas, and the hero video inside `assets/`, ensure your server PHP `upload_max_filesize` and `post_max_size` allow ~25 MB ZIP uploads (or extract `the-grand-affair/` directly into `wp-content/themes/` via FTP/SFTP).

---

## 2. One-Click Demo Setup (Recommended)

Right after activating the theme:

1. In the left WordPress Admin menu, click **Atelier Studio** (or the welcome banner button **Open Setup Center**).
2. Under the **Overview & Demo Import** tab, click **Import Complete Demo Content & Setup Site**.
3. The setup assistant safely creates:
   - Your core pages (**Home**, **About**, **Events**, **Themes**, **360° Experience**, **Packages**, **Gallery**, and **Contact**), each wired to its matching template.
   - Your **Main Header Menu** and **Footer Atelier Menu**.
   - Media Library uploads plus starter entries under **Services & Events**, **Packages**, **Gallery**, and all 6 **360° Event Themes**.

---

## 3. Changing Logo, Favicon, Colors & Typography

You can adjust visual branding in either **Atelier Studio** or **Appearance → Customize**:

- **Business Name, Crest & Logo:**
  Go to **Atelier Studio → Branding, Header & Footer** (or **Appearance → Customize → Atelier Branding**). Upload your logo via the **Choose Logo** button or customize the 2-letter monogram, tagline, and cities line.
- **Favicon (Browser Tab Icon):**
  Go to **Appearance → Customize → Site Identity → Site Icon** and upload a square icon (`512×512px`).
- **Colors & Fonts:**
  Go to **Atelier Studio → Global Design Tokens** (or **Appearance → Customize → Global Design, Colors & Typography**). Pick your Page Background, Alternate Surface, Primary Accent, Gold Accent, Text Ink, Heading Serif font, Body Sans font, button/card corner radius, and section vertical spacing.

---

## 4. Editing, Hiding & Reordering the Homepage

1. Open **Atelier Studio → Homepage Builder**.
2. **Reorder Sections:** Use the **↑ / ↓** buttons next to **Cinematic Animated Hero**, **About & Philosophy**, **Services**, **Signature Themes**, **360° Experience**, **Packages**, **Gallery**, **Testimonials**, and **Contact Invitation**, or uncheck any section to hide it cleanly.
3. **Hero Video / Image & Motion:** Switch between **Cinematic Video Loop**, **High-Resolution Photograph**, or **Espresso Gradient**, adjust dark overlay contrast (`10%–90%`), upload replacement MP4 video or photos via the WordPress Media Library, edit both lines of the headline, CTA labels/links, and toggle entrance or parallax animations.
4. Click **Save Changes**.
5. *Bonus:* You can also edit the **Home** page directly under **Pages → Home** in Gutenberg to append extra WordPress blocks below the curated sections.

---

## 5. Editing Website Pages & Adding New Pages

- Go to **Pages** (or **Atelier Studio → Pages & Content Hub**) to edit **About**, **Events**, **Themes**, **360° Experience**, **Packages**, **Gallery**, and **Contact**—or click **Add New Page**.
- When creating a custom page in Gutenberg, open the **Block Inserter (+)** → **Patterns → The Grand Affair Atelier** to drop pre-styled architectural sections, live **360° Viewer** blocks (`[tga_360_viewer]`), **Enquiry Forms** (`[tga_enquiry_form]`), **Services Showcase** (`[tga_services]`), **Packages** (`[tga_packages]`), or **Gallery Grids** (`[tga_gallery]`).

---

## 6. Managing Services & Planning Packages

- **Services & Events (`Services & Events` menu):**
  Add, edit, or delete services; manage categories in **Service & Event Categories**; enter a **Display Number** (`01`, `02`...), **Subtitle**, **Starting Price / Guest Scale**, bullet **Highlights**, **Featured Image**, and additional **Service Gallery Images** from the Media Library. Use **Page Attributes → Order** (`menu_order`) to set display order—or uncheck **Enable** to hide temporarily.
- **Packages (`Packages` menu):**
  Manage pricing tiers, deliverables, **Signature Choice** highlight badges, starting pricing text, per-package enquiry button labels and destinations, and ordering.

---

## 7. Managing the Gallery

1. Click **Gallery Categories** to organize items (for example *Ceremonies*, *Receptions*, *Florals & Design*).
2. Click **Gallery → Add Gallery Item**:
   - Upload a **Featured Image** or switch **Media Type** to **Video** and upload an `.mp4` clip.
   - Add a **Caption**, optionally tick **Mark as Featured Gallery Highlight**, assign categories, set **Order**, and click **Publish**.

---

## 8. Managing 360-Degree Event Themes & Hotspots

Every active item under **360° Event Themes** automatically updates both the **Themes Archive** and the **Interactive Three.js 360° Viewer**:

1. Go to **360° Event Themes → Add New** (or edit an existing theme).
2. Set the Theme Title, editorial description, a client-managed **Theme Category**, Mood tags, Venue Fit, and 3 Color Swatches.
3. Set the card photo via **Featured Image**.
4. In the **360° Panorama Asset & Interactive Hotspots** box:
   - Click **Upload / Select 360° Image** and choose an equirectangular `2:1` panoramic JPEG (`4096×2048px` recommended).
   - Adjust **Initial Camera Yaw / Pitch**.
   - Click **+ Add 360° Hotspot Marker**, choose a category (*Stage, Entrance, Seating, Lighting, Dining, Decorations*), type a label & description, and **click anywhere directly on the panoramic preview image** to place its exact U/V coordinate!
   - Toggle **Enable this theme**, mark themes to **Feature on the homepage**, or adjust **Order** under Page Attributes whenever needed.

The homepage gallery and contact invitation are independently editable and can be hidden or reordered in **Atelier Studio → Homepage Builder**. Gallery entries are managed through the WordPress Media Library and the **Gallery** post type.

---

## 9. Editing Contact Details & Customizing Enquiry Forms

- **Contact & Social Details:**
  Update office titles, physical addresses, telephone numbers, email, salon hours, and Instagram/Pinterest/LinkedIn links under **Atelier Studio → Contact & Socials**.
- **Enquiry Form Builder & Notifications:**
  Open **Atelier Studio → Enquiry Form & Emails** to customize:
  - Form heading, submit button text, confirmation & error copy.
  - Notification email recipient (defaults to your Contact Email or WordPress Admin Email).
  - Show/hide checkboxes, required toggles, and custom labels for every form field (including **Estimated Budget**).
  - Optional external webhook URL (leave blank to keep everything self-contained in WordPress).
- **Viewing Submitted Enquiries:**
  Open **Enquiries** in the left WordPress Admin menu to review customer dossiers, update statuses (*New, In Review, Consultation Scheduled, Quoted, Archived*), record private director notes, or click **Export CSV**.

---

## 10. Configuring the Luxury Concierge Chatbot (n8n)

1. Go to **Atelier Studio → Concierge Chatbot** (or **Appearance → Customize → Celebration Concierge Chatbot** for live text previews).
2. Customize the header wordmark, subtitle, hover tooltip, welcome greeting, input placeholder, and suggested prompt chips.
3. Paste your private **n8n Chat Trigger Webhook URL** into **Atelier Studio → Concierge Chatbot** and click **Save Changes** (or define `define( 'TGA_N8N_CHAT_URL', '...' );` inside `wp-config.php`).
   - All messages are proxied securely server-side through WordPress AJAX (`admin-ajax.php`), so webhook URLs and secrets are never exposed in public HTML or frontend JavaScript.

---

## 11. Requirements & Optional Plugins

- **Required Plugins:** **None.** Zero third-party or paid plugins are needed; Three.js (`v0.176.0`, MIT License) is bundled locally inside `assets/vendor/three/`.
- **Optional Recommendations:** An SMTP mail plugin (such as *WP Mail SMTP*) if your web host restricts standard PHP `wp_mail()` email delivery for Enquiry notifications.
