
# NRDS Business Theme

A custom WordPress theme for National Readiness & Defense: color themes, a sized or full-screen layout, left and right sidebars you can switch on and off, and a four-column footer.

## Usage

### Installation

1. Build the zip with `./build-zip.sh` (it lands in `~/Downloads`), or clone this repository into `wp-content/themes/`:

   ```sh
   git clone <repo-url> nrds
   ```

2. In your WordPress admin dashboard, go to **Appearance > Themes** (or **Add New > Upload Theme** for the zip).

3. Activate the **NRDS Business Theme**.

### Theme Settings (Appearance > Theme Settings)

- **Layout & Sidebars**
  - *Site width*: **Sized** (centered, with a maximum content width set by the slider) or **Full screen** (edge to edge).
  - *Sidebars*: turn the left and right sidebars on or off separately for the front page, posts, pages, and the blog/archives/search. A sidebar only appears when its widget area has widgets.
  - Single posts and pages can override the sidebars in the **Sidebars** box on their edit screen. The **Full Width (no sidebars)** page template never shows them.
  - *Buttons*: angled (knife-edge, the default), rounded (with a corner radius) or square corners, for theme, block, form and WooCommerce buttons.
  - *Back-to-top button*: a round button that appears after scrolling down.
- **Header**: sticky header on/off, the thin top bar on/off, the header logo's width, and an optional header button (text and link, for example "Book a Class"; hidden on phones).
- **Typography**: body and heading fonts (a list of Google Fonts plus system and Georgia fonts that need no download), base text size, headings in capitals or as typed, and whether fonts load from Google Fonts at all. Only the two chosen fonts are loaded, and the block editor uses them too.
- **Colors**: a four-color palette (Primary, Dark, Secondary, Light). The defaults are the logo colors: orange `#ff4c00`, black, charcoal `#333333` and white. Color themes fill in all four colors at once (NRDS Blaze, Navy & Orange, Signal Red, Field Olive, Woodland, Desert Tan); every theme keeps white as the light color. The screen shows a live preview and checks the text contrast of each combination. The palette also becomes the block editor's color palette.
- **Blog**: grid or list layout, column count (automatic, 2, 3 or 4), featured images in lists, excerpt length, the "Read more" text, which post details show (date, author, categories), and tags and previous/next links on single posts.
- **Post Header**: the banner with the title over an image at the top of posts, and of pages if turned on. See *Post header* below.
- **Footer**: brand column on/off, footer logo, about text, social links (Facebook, Instagram, X, YouTube, LinkedIn, email), a disclaimer band and the copyright line (`{year}` is replaced with the current year).
  - *Footer logo*: upload a **light version** (for dark backgrounds) and a **dark version** (for light backgrounds) from the Media Library, then choose what the footer shows: **Automatic** (the light version on a dark footer, the dark version on a light one, judged from the palette's Dark color), either version, the header's site logo, the site name as text, or **Off**. Off hides only the logo; the about text and social icons stay. If the version needed hasn't been uploaded, the footer falls back to the site logo, then the site name.

### Post header

Posts show a header banner by default. The banner uses, in order: the post's featured image, the **Default header image** from Theme Settings → Post Header, then the header image from Customize → Header Image. With no image at all it shows in the palette's Dark color, or the plain title if that is chosen.

- *Theme Settings → Post Header* sets: on/off for posts and for pages, the default image, banner height on wide screens and on phones, how much the image is darkened, the image focus (center, top or bottom), title alignment and position, whether post details show in the banner, and the **header image size**.
- *Header image size*: WordPress saves a copy of each uploaded image at this width and height (cropped or scaled), named "Post header", and the banner uses it. Images uploaded before a size change keep their old copy until thumbnails are regenerated (for example with the Regenerate Thumbnails plugin).
- *Per post or page*: the **Header Image** box on the edit screen overrides the defaults for that one post: show or hide the banner, its height on wide screens and on phones, and the image focus. Blank boxes use the theme defaults.
- The front page, the Full Width template, and WooCommerce's cart, checkout and account pages never show the banner.

### Primary menu

- Menu items with sub-items get dropdowns. On wide screens a submenu opens as a panel below its item when it is hovered, reached with the keyboard (Tab), or its chevron is clicked or tapped; a third level flies out to the side. Escape or a click elsewhere closes it, and a panel that would run off the right edge of the window opens leftward instead.
- Up to 900px wide (phones and portrait tablets) the menu collapses behind the ☰ button, and each submenu opens as a collapsible section with its chevron.
- Between 901px and 1180px the menu tightens its spacing so the logo, menu and header icons fit on one row.
- Build the dropdowns under **Appearance > Menus** by dragging items under another item.

### Footer

The footer has, from top to bottom:

1. **Footer Newsletter Band** widget area: a full-width band for a sign-up form or call to action.
2. **Four columns.** Column 1 starts with the brand block (logo or site title, about text, social icons). Each column then shows:
   - the menu assigned to the **Footer Column 1–4** menu location (its name becomes the column heading),
   - widgets in the **Footer Column 1–4** widget area (text, images, buttons, any block),
   - anything a plugin or child theme hooks to `nrds_footer_column_1` … `nrds_footer_column_4`.

   Empty columns are skipped and the rest share the width. Four columns become two on tablets and one on phones.
3. **Disclaimer** band (Theme Settings > Footer).
4. **Bottom bar**: copyright line, the **Footer Bottom Bar Menu** location and the **Footer Bottom Bar** widget area.

### WooCommerce store

Everything below turns on when the WooCommerce plugin is active; without it the theme is unchanged.

- **Theme Settings > Store** lists the pages a store needs and whether each one is set up: Shop, Cart, Checkout, My account, Terms and conditions, Privacy policy, and Refund and returns policy. **Create missing pages** makes any that are missing:
  - Shop, Cart, Checkout, My account and Refund and returns policy come from WooCommerce's own installer, so they get the content WooCommerce expects (the Cart and Checkout blocks).
  - Terms and conditions and Privacy policy are created as drafts with placeholder text (the privacy page uses WordPress's privacy policy template). Replace the text and publish them; the terms checkbox appears at checkout once the Terms page is published.
  - Each page is linked to WooCommerce (WooCommerce > Settings > Advanced > Page setup) or, for privacy, to Settings > Privacy.
- **Layout:** shop and product pages use the theme layout. Theme Settings > Layout & Sidebars gets two more rows, *Shop & product categories* (left sidebar on by default) and *Products* (full width by default). On those pages the left sidebar shows the **Shop Sidebar** widget area, which is meant for product filters and categories. Cart, checkout and account pages never show sidebars.
- **Header:** account and cart icons next to the menu; the cart icon shows the item count and updates after add-to-cart.
- **Styling:** product grid, product pages, notices, forms, cart and checkout (block and classic) and My Account use the theme palette and buttons (`assets/css/woocommerce.css`).
- The theme overrides no WooCommerce templates (there is no `woocommerce/` folder); it only uses WooCommerce's hooks and CSS, so WooCommerce updates never leave theme files out of date.
- Products per row, image cropping and the store notice are set in **Customize > WooCommerce**.

### Customization

- Settings live in `inc/settings.php` (fields, defaults, color themes) and `inc/admin-settings.php` (the settings screen).
- Sidebar rules live in `inc/layout.php`.
- Styles are in `style.css` and `assets/css/`. Colors come from the custom properties in `assets/css/tokens.css` (`--nrd-primary`, `--nrd-dark`, `--nrd-secondary`, `--nrd-light` and shades derived from them), which Theme Settings overrides.
- Add or edit menus under **Appearance > Menus** and widgets under **Appearance > Widgets**.

### Development

- Templates: `header.php`, `footer.php`, `index.php` (blog, archives, search), `front-page.php`, `page.php`, `single.php`, `404.php`, `comments.php`, `searchform.php`, `page-full-width.php`, `sidebar-left.php`, `sidebar-right.php`
- Template parts: `template-parts/header/`, `template-parts/footer/`, `template-parts/content*.php`
- PHP helpers: `inc/` (`settings.php`, `layout.php`, `template-tags.php`, `navigation.php`, `post-header.php`, `icons.php`, `admin-settings.php`) and `inc/woocommerce/` (store support, loaded only when WooCommerce is active), plus `inc/sensei-lms.php` (Sensei LMS adjustments: hides the "There are no published lessons in this course yet." notice and the "Please contact the course administrator to sign up for this course." self-enrollment notice)
- Stylesheets are enqueued in order by `nrds_theme_scripts()` in `functions.php`; `screens.css` holds all breakpoints and loads last.
- Scripts: `assets/js/script.js` (sticky header, mobile menu, dropdown submenus), `assets/js/admin-settings.js` (Theme Settings screen)
- `nrds-site/` is a static HTML mockup of the design; it isn't part of the theme zip.

### Support

For questions or support, contact the author at [nrds.life](http://nrds.life/).
