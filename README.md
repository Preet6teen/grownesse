# Grownesse - Creative Agency Website & WordPress Theme

A pixel-perfect reverse-engineered recreation of [https://grownesse.com/](https://grownesse.com/).

This project delivers a **dual-architecture implementation**:
1. **Full Standalone Static Web Application:** 25 complete HTML5/CSS3/JS pages that can be opened and tested immediately in any modern browser without server dependencies.
2. **Complete Installable WordPress Theme:** Fully packaged WordPress theme with Elementor page builder compatibility, custom Elementor widgets, and custom post types.

---

## 1. Recreated Pages Catalog (25 Pages)

| Page | File | Description |
| :--- | :--- | :--- |
| **Landing & Demos Showcase** | [index.html](file:///Users/pratish/Desktop/Grownesse/index.html) | Interactive showcase of all home variations, inner pages, feature highlights, and template demo links. |
| **Homepage One** | [home-one.html](file:///Users/pratish/Desktop/Grownesse/home-one.html) | Signature dark agency layout with interactive mega-menu, services matrix, project showcase, skills radar, team, testimonials, and footer. |
| **Homepage Two** | [home-two.html](file:///Users/pratish/Desktop/Grownesse/home-two.html) | High-impact typography hero featuring massive Anton letterforms, staggered agency cards, and interactive services. |
| **Homepage Three** | [home-three.html](file:///Users/pratish/Desktop/Grownesse/home-three.html) | Creative studio portfolio layout with split hero, client marquee, and interactive case study accordion. |
| **About One** | [about-one.html](file:///Users/pratish/Desktop/Grownesse/about-one.html) | Agency history, mission, philosophy, animated statistic counters, timeline milestones, and awards. |
| **About Two** | [about-two.html](file:///Users/pratish/Desktop/Grownesse/about-two.html) | Creative leadership profile, editorial marquee, studio culture, and team gallery. |
| **About Three** | [about-three.html](file:///Users/pratish/Desktop/Grownesse/about-three.html) | Visual agency gallery, founder letter, impact metrics, and leadership roster. |
| **Service One** | [service-one.html](file:///Users/pratish/Desktop/Grownesse/service-one.html) | Service capabilities matrix: Branding, UI/UX, Webflow, Full-Stack Development, Motion Graphics. |
| **Service Two** | [service-two.html](file:///Users/pratish/Desktop/Grownesse/service-two.html) | Vertical interactive service cards with hover image reveal triggers. |
| **Portfolio One** | [portfolio-one.html](file:///Users/pratish/Desktop/Grownesse/portfolio-one.html) | Grid project showcase with category filtering, client credits, and hover zoom effects. |
| **Portfolio Two** | [portfolio-two.html](file:///Users/pratish/Desktop/Grownesse/portfolio-two.html) | Staggered full-width visual portfolio showcase with interactive hover states. |
| **Portfolio Three** | [portfolio-three.html](file:///Users/pratish/Desktop/Grownesse/portfolio-three.html) | Minimal typography & project card list layout. |
| **Portfolio Details** | [portfolio-details.html](file:///Users/pratish/Desktop/Grownesse/portfolio-details.html) | In-depth case study page: challenge, execution, visual assets, results, and project pager. |
| **Team** | [team.html](file:///Users/pratish/Desktop/Grownesse/team.html) | Agency roster grid with member photos, role tags, and social profiles. |
| **Team Details** | [team-details.html](file:///Users/pratish/Desktop/Grownesse/team-details.html) | Individual profile: bio, disciplines, highlighted projects, and direct contact form. |
| **Blog One** | [blog-one.html](file:///Users/pratish/Desktop/Grownesse/blog-one.html) | Card-based journal layout with featured article, author badges, and read times. |
| **Blog Two** | [blog-two.html](file:///Users/pratish/Desktop/Grownesse/blog-two.html) | List-based editorial journal with prominent imagery and excerpt summaries. |
| **Blog Three** | [blog-three.html](file:///Users/pratish/Desktop/Grownesse/blog-three.html) | Magazine layout with multi-column news and newsletter signup. |
| **Blog Details** | [blog-details.html](file:///Users/pratish/Desktop/Grownesse/blog-details.html) | Full article page with blockquotes, styled code/headings, author box, and related articles. |
| **Pricing** | [pricing.html](file:///Users/pratish/Desktop/Grownesse/pricing.html) | Tiered pricing comparison cards, feature matrix, and expandable FAQ accordions. |
| **Contact One** | [contact-one.html](file:///Users/pratish/Desktop/Grownesse/contact-one.html) | Comprehensive inquiry form with office locations, maps, phone, and direct email triggers. |
| **Contact Two** | [contact-two.html](file:///Users/pratish/Desktop/Grownesse/contact-two.html) | Split consultation request form with scheduling section. |
| **Contact Three** | [contact-three.html](file:///Users/pratish/Desktop/Grownesse/contact-three.html) | Minimalist direct message interface with editorial headlines. |
| **404 Not Found** | [404.html](file:///Users/pratish/Desktop/Grownesse/404.html) | Styled error screen with animated back-to-home CTA. |
| **401 Protected** | [401.html](file:///Users/pratish/Desktop/Grownesse/401.html) | Password protection prompt modal with unlock action. |

---

## 2. WordPress Theme Architecture & Files

The theme is ready to be installed directly into WordPress under `wp-content/themes/grownesse`:

- **[style.css](file:///Users/pratish/Desktop/Grownesse/style.css):** Theme declaration header, Gutenberg wide/full alignment rules, accessibility classes.
- **[functions.php](file:///Users/pratish/Desktop/Grownesse/functions.php):** Asset enqueueing, custom post types (`grownesse_portfolio`, `grownesse_team`, `grownesse_service`), navigation menus, and Elementor widget auto-loader.
- **[header.php](file:///Users/pratish/Desktop/Grownesse/header.php):** Dynamic floating header (`rt-nav-bar-v3`) and fullscreen slide-down Mega Menu (`megamenu`).
- **[footer.php](file:///Users/pratish/Desktop/Grownesse/footer.php):** Big CTA banner ("Inspiring brands to captivate & convert"), 4-column widget grid, copyright, and social links.
- **[front-page.php](file:///Users/pratish/Desktop/Grownesse/front-page.php):** Front page template that displays Elementor content when created or falls back to the complete Homepage One layout.
- **[page.php](file:///Users/pratish/Desktop/Grownesse/page.php):** Standard Elementor Canvas & Elementor Full Width template.
- **[single.php](file:///Users/pratish/Desktop/Grownesse/single.php):** Blog article template matching `blog-details.html`.
- **[single-portfolio.php](file:///Users/pratish/Desktop/Grownesse/single-portfolio.php):** Case study template for `grownesse_portfolio` posts.
- **[index.php](file:///Users/pratish/Desktop/Grownesse/index.php):** Default post feed / blog archive with pagination.
- **[404.php](file:///Users/pratish/Desktop/Grownesse/404.php):** Error page template matching `404.html`.

### Custom Elementor Widgets
Located in `inc/widgets/`:
1. **[hero-widget.php](file:///Users/pratish/Desktop/Grownesse/inc/widgets/hero-widget.php):** Editable eyebrow badge, heading, paragraph, animated button, and center graphic.
2. **[portfolio-widget.php](file:///Users/pratish/Desktop/Grownesse/inc/widgets/portfolio-widget.php):** Repeater for project items with image picker, custom URLs, and hover zoom animation.
3. **[services-widget.php](file:///Users/pratish/Desktop/Grownesse/inc/widgets/services-widget.php):** Numbered services list with repeater for titles, descriptions, and interactive hover highlights.
4. **[team-widget.php](file:///Users/pratish/Desktop/Grownesse/inc/widgets/team-widget.php):** Repeater for team cards with member photo, name, role tag, and links.
5. **[testimonials-widget.php](file:///Users/pratish/Desktop/Grownesse/inc/widgets/testimonials-widget.php):** Client review cards with quotes, client names, and company titles.

---

## 3. Assets & Interactivity

- **[css/grownesse.css](file:///Users/pratish/Desktop/Grownesse/css/grownesse.css):** Full 429 KB design system, typography scales, layout grids, CSS custom properties, and responsive media queries.
- **[js/webflow.bundle.js](file:///Users/pratish/Desktop/Grownesse/js/webflow.bundle.js):** Complete interactions runtime bundle.
- **[js/main.js](file:///Users/pratish/Desktop/Grownesse/js/main.js):** Modular controller handling:
  - Fullscreen Mega Menu slide-down and accordion submenus
  - Header dropdown hover & mobile touch toggles
  - Dual-layer button text & arrow hover shifts
  - FAQ and service accordions
  - Smooth anchor link scrolling

---

## 4. How to Test & Preview

### Option A: Standalone Instant Browser Preview
Open [index.html](file:///Users/pratish/Desktop/Grownesse/index.html) directly in any web browser, or launch a quick local server:
```bash
python3 -m http.server 8080
```
Then visit `http://localhost:8080` to browse the entire 25-page site with all interactive menus, animations, and responsive layouts.

### Option B: WordPress & Elementor Installation
1. Copy or zip the contents of this folder into your WordPress installation at:
   `wp-content/themes/grownesse/`
2. In WordPress Admin, navigate to **Appearance > Themes** and click **Activate** on **Grownesse**.
3. In Elementor, search for the **Grownesse Elements** category in the left widget panel to add custom agency widgets to any page.
