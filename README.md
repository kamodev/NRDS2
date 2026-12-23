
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
- **Post Header**: the banner with the title over an image at the top of posts, and of pages that have a featured image. See *Post header* below.
- **Login Page**: see *Login page* below.
- **Integrations**: see *Plugin integrations* below.
- **Footer**: brand column on/off, footer logo, about text, social links (Facebook, Instagram, X, YouTube, LinkedIn, email), a disclaimer band and the copyright line (`{year}` is replaced with the current year).
  - *Footer logo*: upload a **light version** (for dark backgrounds) and a **dark version** (for light backgrounds) from the Media Library, then choose what the footer shows: **Automatic** (the light version on a dark footer, the dark version on a light one, judged from the palette's Dark color), either version, the header's site logo, the site name as text, or **Off**. Off hides only the logo; the about text and social icons stay. If the version needed hasn't been uploaded, the footer falls back to the site logo, then the site name.

### Post header

Posts show a header banner by default, and pages show one when they have a featured image. The banner uses, in order: the post's featured image, the **Default header image** from Theme Settings → Post Header, then the header image from Customize → Header Image. With no image at all it shows in the palette's Dark color, or the plain title if that is chosen.

- *Theme Settings → Post Header* sets: for posts and for pages, **Show**, **Only when it has a featured image** (the default for pages) or **Hide**; the default image, banner height on wide screens and on phones, how much the image is darkened, the image focus (center, top or bottom), title alignment and position, whether post details show in the banner, and the **header image size**.
- *Header image size*: WordPress saves a copy of each uploaded image at this width and height (cropped or scaled), named "Post header", and the banner uses it. Images uploaded before a size change keep their old copy until thumbnails are regenerated (for example with the Regenerate Thumbnails plugin).
- *Per post or page*: the **Header Image** box on the edit screen overrides the defaults for that one post: show or hide the banner, its height on wide screens and on phones, and the image focus. Blank boxes use the theme defaults.
- *Elementor pages* (shown when the Elementor integration runs): pages and posts built with Elementor and shown full width, and pages using Elementor's own **Elementor Full Width** template, can have the banner above the Elementor layout: **No banner** (the default), **on pages that have a featured image**, or **always** (the featured image, else the default header image). Set the featured image in the page's Featured Image box, or in Elementor under the gear icon → Featured Image. The page's own Header Image box still overrides this. When Elementor pages are set to show inside the theme layout (Integrations tab), they follow the *Pages* setting instead, except on the Elementor Full Width template. Pages on the **Elementor Canvas** template never show the banner.
- The front page, the Full Width template, and WooCommerce's cart, checkout and account pages never show the banner.

### Front page

**Appearance → Customize → Front Page** builds the front page, with a live preview. Its **Layout** section chooses what the front page shows: **Page content** (what is written in the block editor, as before; the default) or **Hero and sections**. It needs a static front page (Customize → Homepage Settings, or Settings → Reading → "A static page"). Changes show in the preview straight away and go live when you press **Publish**.

The hero settings are split into five Customizer sections (*Hero: Text*, *Buttons*, *Background*, *Layout and size*, *Extras*), and each setting shows only when it applies (for example the video picker only when the background is a video).

- *Hero*: show or hide it, and set:
  - *Text*: small text above the heading, the heading (blank uses the site title), a highlighted second line in the Primary color, and the text (blank uses the tagline). Four heading sizes.
  - *Buttons*: two buttons, each with its own text, link and style (Primary, Secondary, Light, Dark or Outline), at normal or large size.
  - *Background*: an image (with an optional taller image for phones), a muted looping video, a solid color or a gradient (four directions). Images and videos get a darkening layer with its own color, strength and style (even, stronger at the top or bottom, or stronger behind the text). Image focus, and an optional effect: fixed (the page scrolls over the image) or a slow zoom.
  - *Layout and size*: text over the background, or text beside a picture (left or right). Height on wide screens (full screen, 80%, 60% or 40% of the screen, just fit the text, or a custom height) and on phones. Text alignment (left, center or right), position (top, middle or bottom), width (narrow, medium or wide) and color (light or dark). Bottom edge shape: straight, curve, angle or wave, filled with the first section's background.
  - *Extras*: HTML or a shortcode under the buttons (for example a booking form), a scroll-down arrow, and a fade-in.
- *Sections*: add as many as needed, in any order, and move, duplicate, hide or remove them. Types: **Page content** (the block editor content), **Cards** (picture cards with a title, text and button; 2–4 columns or one row that scrolls sideways; text over the picture or below it), **Feature list** (numbered, check-marked or plain points, with the heading above or beside them), **Call to action**, **Picture and text**, **Latest posts** (optionally from one category), **Testimonials**, **Questions and answers**, **Logos** and **Custom HTML or shortcode** (for an events calendar, form or newsletter plugin).
- Every section has a small text above the heading, a heading (words between `*asterisks*` show in the Primary color), intro text and heading alignment, plus its look: background (light, light gray, dark, Primary color, or an image with darkening), space above and below, which screens it shows on, and a link name so a menu item can jump to it (`/#faq`).
- **Load the sample layout** (in the Layout section) saves a hero and sections based on the NRDS design as a starting point. It replaces the current hero and sections straight away.
- When the hero shows, its heading is the page's main heading and the site title in the header becomes plain text.
- Motion (fade-in, zoom, video, scroll arrow) is turned off for visitors whose device asks for less motion; the hero image shows instead of the video.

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

### Login page

The WordPress sign-in page (`wp-login.php`, also used for password resets) is branded by default. **Theme Settings → Login Page** sets:

- *Look*: **NRDS branded** or **WordPress default** (leaves the page exactly as WordPress makes it).
- *Logo* and its width. With no login logo chosen, the page uses the footer's light logo on a dark or image background, or the site logo on a light one, and falls back to the site name. The logo links to the home page instead of WordPress.org.
- *Background*: the palette's Dark color, a light gray, or an image with adjustable darkening.
- *Message above the form* (sign-in screen only) and a *note below the form*, for example who to contact for help.

The page uses the theme fonts, palette and button style, and its title reads "Log In ‹ Site name".

### Plugin integrations

**Theme Settings → Integrations** has a card for each plugin the theme works with. Each card shows whether the plugin is installed and active (with Install and Activate buttons), a theme-wide **on/off switch** (on by default), and the integration's own options. An integration only runs when its plugin is active and its switch is on; switched off, the theme leaves that plugin exactly as any other theme would.

- **WooCommerce**: see *WooCommerce store* below. The checkout can use a **minimal header and footer** (logo and a secure-checkout note) so buyers are not pulled away from paying; the order confirmation keeps the full header.
- **FunnelKit (Funnel Builder)**: sales, opt-in, checkout, upsell and thank-you steps show only their own content, with no title banner, sidebars or post links, and a minimal or full header and footer. FunnelKit's own checkout designs keep their form styles. For a completely blank step, pick FunnelKit's "Canvas" template on that step.
- **Elementor**:
  - Pages built with Elementor run full width under the theme header, without sidebars or theme padding (or, if chosen, inside the normal theme layout). The title banner with the featured image can show above the layout: Theme Settings → Post Header → *Elementor pages*.
  - Elementor Pro's Theme Builder can replace the header, footer, single and archive templates; all core locations are registered.
  - Elementor's global colors and fonts follow Theme Settings: Primary = Dark, Secondary = Secondary, Text = Dark, Accent = Primary, the theme fonts, and the content width. The whole palette is added as "NRDS" custom colors, and your own Elementor colors are kept. **Restore Elementor's previous colors and fonts** puts back what Elementor had before and turns matching off.
  - Elementor buttons follow the theme's button style.
  - *Editor for new pages and posts*: with Elementor chosen, **Add New** opens Elementor, and an **Add New (Block Editor)** item stays in each menu.
- **Amelia (booking)**:
  - A **Booking (Amelia)** box on posts and pages adds a booking form, service catalog, event list, event calendar or customer panel (Amelia Pro) before or after the content, with a heading, narrowed to a service, category, employee, location, package, event or event tag picked from Amelia's lists.
  - `[nrds_booking type="booking" service="3" heading="Book a lesson"]` places the same section anywhere (types: `booking`, `catalog`, `events`, `calendar`, `panel`; `heading="-"` for none).
  - `[amelia_team_grid]` shows the team (Amelia employees) as cards with location and service filters. The card's **Team grid style** section sets its color scheme (neutral or theme colors), colors and sizes for the whole site. See *Team grid shortcode* below.
  - The section has the anchor `#booking`, so any button linking to `#booking`, including the header button, jumps to the form.
  - Booking forms take the theme colors and fonts (or keep Amelia's own), and the card lists the values to copy into Amelia → Customize for its emails.
  - Sidebars can step aside on pages with a booking form, unless the page picks its own sidebars.
  - **Create a booking page** publishes a "Book an Appointment" page with the step-by-step form.
- **Sensei LMS**: hides "There are no published lessons in this course yet." and the self-enrollment notice "Please contact the course administrator to sign up for this course."; each can be shown again.
- **WP Course Listings**:
  - Course pages get the title banner with the course's featured image (**Course page banner**: always, only with a featured image, or never), and a **Header Image** box on each course to override it. When the banner shows the image, the plugin's own image above the content is left out.
  - *Layout & Sidebars* gets a **Course pages** row for their sidebars.
  - `[course_listings]` cards and lists match the blog's cards and end with a "View course" link (**Course listing cards** switches back to the plugin's own cards). `image_size`, `image_ratio`, `columns` and `show_read_more` on the shortcode still win. Course details, prices, filter buttons and tables take the theme colors and fonts.
  - The plugin isn't on WordPress.org, so the card's button opens its GitHub releases page. Version 0.6.0 of the plugin has its own copy of this integration, which runs in place of the theme's; the settings are shared, so they carry over when the plugin is updated.

### Team grid shortcode (Amelia)

`[amelia_team_grid]` shows your Amelia employees as a grid of cards. Each card has the employee's photo, name, location and service badges, bio, a **Book with …** button and, optionally, a **Next Event** button. Buttons above the grid filter the cards by location and service.

It works when Amelia is active and its integration is switched on (Theme Settings → Integrations). With the integration off, the shortcode isn't registered and shows as plain text.

**Attributes**

| Attribute | Default | What it does |
| --- | --- | --- |
| `booking_url` | `/booking/` | Page with the Amelia booking form. **Book with …** links there with `?ameliaEmployeeId=<id>` added, so the form opens with that employee picked. |
| `events_url` | *(empty)* | Page with the Amelia event list. When set, employees with an upcoming event get a **Next Event** button that opens their next event there (`?ameliaEventId=<id>&ameliaEventPopup=<id>`). Leave it empty to hide the button. |
| `ids` | *(all)* | Only these employee IDs, comma separated, shown in this order. |
| `exclude` | *(none)* | Leave out these employee IDs, comma separated. |

To find an employee's ID, open the **Employee** list in the Booking (Amelia) box on any page's edit screen, which shows each name with its ID, such as "Dana Reyes (#3)".

**On/off switches**: `1` turns a part on, `0` turns it off. All are on by default, and `true`/`false`, `yes`/`no` and `on`/`off` also work.

| Attribute | Turns on or off |
| --- | --- |
| `show_photo` | The employee's photo. |
| `show_name` | The employee's name. |
| `show_bio` | The bio. |
| `show_book_button` | The **Book with …** button. |
| `show_event_button` | The **Next Event** button (it also needs `events_url`). |
| `show_location_badges` | Location badges on the cards. |
| `show_service_badges` | Service badges on the cards. |
| `show_filters` | The whole filter bar. |
| `show_location_filters` | Location buttons in the filter bar. |
| `show_service_filters` | Service buttons in the filter bar. |
| `show_empty_message` | The "No team members match the selected filters." message. |
| `show_locations` | Locations altogether: their badges and filter buttons. |
| `show_services` | Services altogether: their badges and filter buttons. |

Hiding the badges keeps the filters working: a card still matches the locations and services it has. With every filter button off, the filter bar (and its script) is left out. A card with both buttons off has no button row.

**Examples**

```
[amelia_team_grid]
[amelia_team_grid booking_url="/book-a-class/" events_url="/classes/"]
[amelia_team_grid ids="8,3,5" show_filters="0"]
[amelia_team_grid exclude="12" show_services="0"]
[amelia_team_grid show_bio="0" show_service_badges="0" show_location_filters="0"]
[amelia_team_grid ids="3" show_filters="0" show_book_button="0" events_url="/classes/"]
```

**What shows**

- Employees who are visible in Amelia (hidden or blocked employees are left out), sorted by first and last name unless `ids` sets the order.
- Only visible services and locations appear as badges and filters.
- **Next Event** points to the employee's earliest upcoming approved event.
- Filters: click buttons to turn them on or off. A card shows when it matches any chosen location *and* any chosen service. **All** clears the filters, and a message appears when no one matches.
- With no matching employees, or when Amelia's tables can't be read, the shortcode prints nothing.

**Styling**

Set the look for every grid on the site in **Appearance → Theme Settings → Integrations → Amelia → Team grid style**. These settings appear only while Amelia is active and its theme integration is on.

- **Color scheme**: *Neutral grays* (the grid's own colors) or *Theme colors*, which follow the Colors tab (buttons and the active filter use Primary, text uses Dark, and so on).
- **Colors**: card background and border, text, bio text, buttons and active filter, button hover, button text, and the location and service badge colors. A blank color uses the scheme's color.
- **Sizes**: card corner radius (0–40px), space between cards (0–80px) and the narrowest card width (160–480px), which sets how many cards fit in a row.

Under the hood the styles are at the end of `assets/css/amelia.css`, and the colors and sizes are custom properties on `.amelia-team-wrapper`. Theme Settings prints only the values you change, after `amelia.css`. You can also override the properties in a child theme or in Customize → Additional CSS:

```css
.amelia-team-wrapper {
	--atg-accent: var(--nrd-primary);
	--atg-accent-hover: var(--nrd-primary-hover);
	--atg-accent-text: var(--nrd-on-primary);
}
```

| Property | Default | Used for |
| --- | --- | --- |
| `--atg-bg` | `#ffffff` | Card and filter button background |
| `--atg-border` | `#e5e7eb` | Card border |
| `--atg-text` | `#111827` | Names and text |
| `--atg-muted` | `#4b5563` | Bio and the "no matches" message |
| `--atg-accent` / `--atg-accent-hover` | `#111827` / `#1f2937` | **Book with …** button, active filters, focus outlines |
| `--atg-accent-text` | `#ffffff` | Text on the accent color |
| `--atg-loc-bg` / `--atg-loc-text` | `#eef2ff` / `#3730a3` | Location badges |
| `--atg-svc-bg` / `--atg-svc-text` | `#f3f4f6` / `#1f2937` | Service badges |
| `--atg-radius` | `10px` | Card corners |
| `--atg-gap` | `24px` | Space between cards |
| `--atg-card-min` | `260px` | Narrowest card width |

On phones (600px and narrower) the grid is one column and the buttons run full width. The filter script, `assets/js/amelia-team-grid.js`, loads only on pages where the grid has filter buttons.

### WooCommerce store

Everything below turns on when the WooCommerce plugin is active and its integration is switched on; otherwise the theme is unchanged.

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

- Settings live in `inc/settings.php` (fields, defaults, color themes) and `inc/admin-settings.php` (the settings screen). Integrations add their own fields through the `nrds_choice_fields`, `nrds_number_fields` and `nrds_extra_color_fields` filters (the team grid style settings work this way); they're saved in the same option and kept while the integration is off.
- Sidebar rules live in `inc/layout.php`.
- Styles are in `style.css` and `assets/css/`. Colors come from the custom properties in `assets/css/tokens.css` (`--nrd-primary`, `--nrd-dark`, `--nrd-secondary`, `--nrd-light` and shades derived from them), which Theme Settings overrides.
- Add or edit menus under **Appearance > Menus** and widgets under **Appearance > Widgets**.

### Development

- Templates: `header.php`, `footer.php`, `index.php` (blog, archives, search), `front-page.php`, `page.php`, `single.php`, `404.php`, `comments.php`, `searchform.php`, `page-full-width.php`, `sidebar-left.php`, `sidebar-right.php`
- Template parts: `template-parts/header/`, `template-parts/footer/`, `template-parts/content*.php`
- PHP helpers: `inc/` (`settings.php`, `layout.php`, `template-tags.php`, `navigation.php`, `post-header.php`, `login.php`, `front-page.php`, `customize-front-page.php`, `icons.php`, `admin-settings.php`)
- Front page builder: `inc/front-page.php` defines the hero fields and section types once (the Customizer controls, saving and defaults are built from them), saves them in the `nrds_front_page` option and prints the page. `inc/customize-front-page.php` adds the Customize → Front Page panel: native controls for the layout choice and the hero, and the sections editor, a custom control (`inc/class-nrds-fp-sections-control.php`). Styles are in `assets/css/front-page.css` and `assets/css/admin/customize-front-page.css`.
- Plugin integrations: `inc/integrations/`. `integrations.php` lists them and loads each one's file (`woocommerce/`, `funnelkit.php`, `elementor.php`, `amelia.php` with `amelia-team-grid.php`, `sensei-lms.php`, `course-listings.php`) only when its plugin is active and its switch is on; `admin.php` draws the Integrations tab. Their styles are `assets/css/woocommerce.css`, `elementor.css`, `amelia.css` and `course-listings.css`.
- Hooks for plugins and child themes: `nrds_bare_content` and `nrds_bare_full_width` (show a post's content alone, with no banner or sidebars), `nrds_minimal_header` (logo-only header and short footer), `nrds_do_header_location`, `nrds_do_footer_location` and `nrds_do_content_location` (let a page builder print the header, footer, single or archive), `nrds_integrations` and `nrds_integration_loaders` (add an integration), `nrds_integration_panel_{slug}` (extra content on an integration's card), `nrds_choice_fields`, `nrds_number_fields` and `nrds_extra_color_fields` (add settings), `nrds_funnel_post_types`, `nrds_amelia_form_types`, `nrds_amelia_post_types`, and for the front page `nrds_fp_hero_fields`, `nrds_fp_section_types` (add or change section types) and `nrds_fp_do_section` (print a section yourself).
- Stylesheets are enqueued in order by `nrds_theme_scripts()` in `functions.php`; `screens.css` holds all breakpoints and loads last.
- Scripts: `assets/js/script.js` (sticky header, mobile menu, dropdown submenus), `assets/js/admin-settings.js` (Theme Settings screen), `assets/js/customize-front-page.js` (Customize → Front Page), `assets/js/amelia-team-grid.js` (`[amelia_team_grid]` filters, loaded only on pages that show the filter bar)
- `nrds-site/` is a static HTML mockup of the design; it isn't part of the theme zip.

### Coding standards

The PHP follows the [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards) (WPCS 3) with PHP 7.4+ and WordPress 6.1+ compatibility checks, and the JavaScript follows the WordPress ESLint rules. To check:

```sh
composer install && composer lint      # PHP (composer lint:fix fixes what it can)
npm install && npm run lint:js         # JavaScript (npm run lint:js:fix)
```

The rules are in `phpcs.xml.dist` and `eslint.config.js`. The dev tooling (`vendor/`, `node_modules/`, the composer, npm and lint config files) is left out of the theme zip.

### Support

For questions or support, contact the author at [nrds.life](http://nrds.life/).
