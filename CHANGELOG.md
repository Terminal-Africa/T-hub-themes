# Changelog

## 2026-12-29

- lekki 1.9.4: Home, About, Services, Contact and FAQ now open at full width in the page editor, with the same side spacing as the site. Works for Lekki and themes built on it. Every section of the page layouts can now be added to any page: in the editor, + > Patterns > T-Hub sections (whole pages are under T-Hub full pages). Sections show at full width on ordinary pages too, and a page that starts with a Hero or Page title section uses that instead of the automatic title. The value cards on About line up, and the theme has its own thumbnail.
- thub-core 1.3.1: has its own icon on the Updates screen.
- bole 2.3.0: new "Why choose us" section for the home page, with the same kind of layout as Testimonials. Appearance > Customize > Bole: home page sections has a switch for each, so a site can show one, both or neither. Existing home pages get the section on the next wp-admin visit, switched off, so it only appears when you turn it on. All of Bole's sections are in the editor's pattern list, for use on any page (needs lekki 1.9.4). Also lines up the cards in Our vision and mission, How it works and Testimonials, and gives Bole its own thumbnail.
- thub-core 1.3.0: sites on a T-Hub theme with no services get six ready-written ones (International shipping, Local delivery, Imports, Customs clearance, Packaging, Shipping advice) on the next wp-admin visit. Edit or delete them under Services; deleted ones don't come back. Sites that already have services are not touched.
- lekki 1.9.3: the "No services yet" message only shows in the page editor, never on the site, even when you're logged in.
- atmosphere 1.2.1: when a site moves from a temporary address to its real domain, the theme's own photos keep working. Before, pages kept loading them from the old address and they showed as broken. The page editor shows them correctly too. Photos you uploaded yourself are not touched.
- atmosphere 1.2.0: every section can be added to any page. In the page editor, open + > Patterns > T-Hub sections and pick from 14: Hero, Page title, Two photo tiles, Services, Services (full list), Track a package, How it works, About us, Full-width photo, Our values, Testimonial, Questions, Contact and Call to action. Sections stay full width on ordinary pages too.
- atmosphere 1.1.1: sections in the page editor have the same width and side space as on the site, also with Lekki 1.9.4. No change to the site itself.
- atmosphere 1.1.0: all button settings are in one place, Customize > Atmosphere: buttons. Set the background and text of the primary button (black by default) and the secondary button (white by default), the secondary border and the corner radius. The colours now apply everywhere, including on photos and in the header, and swap when you point at a button. The page editor calls the two styles Primary and Secondary.
- atmosphere 1.0.0: new black and white theme. Full-width photos, very large condensed headlines, square edges, a see-through header on the home page and a services row that scrolls sideways. Has its own Home, About, Services, Contact, FAQ and 404 layouts, and its own black and white images that each site can replace. Colour photos show in black and white unless that is turned off in Customize > Atmosphere: style. A service can have its own picture (Featured image). Built on Lekki, so Lekki must be installed.
- thub-core 1.2.0: theme and plugin updates come from GitHub. When a new version is merged to main, it appears in Network Admin > Updates, with release notes and optional auto-updates. No more zip uploads after this one. Shows a warning in Network Admin if GitHub can't be reached.
- lekki 1.9.2 and bole 2.2.1: marked as updated from GitHub, so WordPress never offers a same-named theme from wordpress.org. No visual change.

## 2026-12-21

- lekki 1.9.1: Appearance > Menus has a "T-Hub app links" box with Track a package, Get a quote, Book a shipment, Log in and Sign up. Each points to the site's app (app.<domain>) automatically.
- bole 2.2.0 and lekki 1.9.0: new FAQ page, built from editable blocks, with questions grouped by topic (booking and prices, pickup and delivery, tracking, payments, international and customs) and a contact call to action. Created on the next wp-admin visit when the site has no FAQ page; an existing FAQ page made with Elementor or the other theme appears in the layout notice. Also available as the T-Hub FAQ page pattern.
- bole 2.2.0: the hero background is animated: a glowing dot travels slowly along each dotted route (16 to 20 seconds a trip). It stops for visitors who turn off motion in their device settings. Sites that replaced the hero image with a photo are not affected.
- lekki 1.8.1: pages built with Elementor (Home, About, Services or What we offer, Contact, Contact us or Get in touch) show up in the wp-admin notice too, and the button turns them into the theme's editable block layout. Elementor's own data is kept, so Edit with Elementor can bring a design back.
- lekki 1.8.0: switching between Lekki and Bole now swaps the Home, About, Services and Contact pages to the new theme's own layout on the next wp-admin visit, when they still hold the other theme's untouched layout (old version kept as a revision). If those pages were edited, wp-admin shows a notice with a "Use this theme's page layouts" button instead. Bole needs no update for this.

## 2026-12-05 (Lekki)

- bole 2.1.0: its own design, based on the layout of the Roofing Maintenance Company theme (GPL): white header with centred menu, photo hero with rating and split headline, About with image badges and checklist, dark vision and mission cards, service cards with icons, navy How it works band, testimonial grid with a featured quote, FAQ cards, navy page banners and a dark footer with a quote card. Navy, orange and grey palette, Plus Jakarta Sans and Inter. Hero and About images are placeholders each site replaces in the editor. Still built on Lekki (pages, T-Hub blocks, Customizer).
- lekki 1.7.0: Plus Jakarta Sans and Inter font choices. Child themes can ship their own page layouts.
- bole 2.0.0: rebuilt as a child theme of Lekki with the Terminal look: black header and footer, orange pill buttons, cream sections, Hind font, 16px cards. Gets all of Lekki's editable pages, T-Hub blocks and Customizer settings. Replaces the old block-theme Bole (ACF blocks); pages made by old Bole are switched over on activation. Needs Lekki installed. ACF Pro is no longer required by the theme.
- lekki 1.6.0: new Customizer options: Hind font, header colours (light or dark), footer colours (light or dark), card and panel corner radius. Button radius goes up to 30px. Child themes can set their own starting values.
- lekki 1.5.0: home page services are short cards with an icon, title, one line and "Learn more"; each card links to that service on the Services page. The Services block has a "Short cards" toggle. Icons follow the icon chosen per service in T-Hub Core.
- lekki 1.4.0: the editor now looks like the site (theme styles, Customizer colours and fonts loaded in the editor). New T-Hub blocks with a live preview replace the shortcodes and raw HTML: Services, Contact details and form, Legal text, Tracking card (route codes, tracking number and delivery time editable in the sidebar) and Scrolling ticker (items editable in the sidebar). Each block's sidebar says where its content is edited. Existing pages are switched to the new blocks on the next admin visit; shortcodes keep working.
- lekki 1.3.1: primary button text defaults to white.
- lekki 1.3.0: designed inner pages. About, Services and Contact now use the full-width layout with editable blocks: page hero, story, stats, values, steps, quote, contact cards beside the form, track band, FAQ and CTA (also available as patterns). Services grid no longer squeezed into the narrow text column. Privacy and Terms get a page hero and a readable single column with section dividers. Editors see a small link under each shortcode pointing to where its text is edited. Untouched starter pages on existing sites switch over on the next admin visit (old content kept as a revision). Fixed the quote size on the home page.
- lekki 1.2.3: base text size default 16px (was 14px); menu 15px, landing text at least 15px, footer 14px.
- lekki 1.2.2: buttons are 48px tall (primary and outline match) with 15px text; header Sign up 42px with 14px text.
- lekki 1.2.1: menu links set to #track, #book, #quote, #login or #signup now go to the app (they did nothing before). Shortcuts also work with thub-core 1.0.0.
- lekki 1.2.0: new default palette (text #1E0F00, background #F4EEE8, secondary text #3A3931, borders #F4CCAB, accent #FD6902, section background #F4E2D4). New Customizer colours for primary button background, primary button text and the secondary (outline) button, applied to every button on the site. Button corner radius defaults to 8px.
- lekki 1.1.2: header fixes. Log in now lines up with Sign up. When no menu is assigned, the header shows Services, About, Contact and Track shipment instead of Forma's demo links, and an existing "Main menu" is assigned automatically.
- lekki 1.1.1: Customizer panels renamed from "Forma: ..." to "Lekki: ...".
- lekki 1.1.0: livelier home page. Hero with a live-tracking card and route graphic, scrolling ticker of selling points, stats beside the About text, service cards with large numbers and hover lift, dark How it works band with numbered steps, customer quote, Track a package band, FAQ accordion. Sites still showing the untouched 1.0 home page get the new one on the next admin visit (old version kept as a revision).
- lekki 1.0.3: new default palette (warm brown and sand): text #362206, background #F6F5F0, secondary text #3B312B, borders #DAD7D1, accent #E3CCAD, section background #EBE4DF. All of Forma's green tints replaced to match.
- lekki 1.0.2: all text and Customizer labels now in English (were Italian unless WordPress loaded the translation). Shop settings only show when WooCommerce is active.
- lekki 1.0.1: pages left over from Bole (Home, About, Services, Contact, Privacy, Terms) are switched to Lekki content, so the editor no longer warns about missing acf/ blocks. The old content is kept as a revision. Runs once on the next admin visit.
- lekki 1.0.0: new classic theme based on Forma Studio 0.11.3. Keeps Forma's Customizer design controls and adds the T-Hub variables: announcement bar, Log in / Sign up, app link shortcuts, contact details and socials in the footer, services, WPForms contact page and legal pages. Creates the standard pages and menu on activation. Runs on WordPress 6.4 and PHP 7.4.
- thub-core 1.1.0: adds `thub_link()` so any theme can resolve `#book`, `#quote`, `#track`, `#login`, `#signup` and site paths.

## 2026-12-05 (later)

- bole 1.1.3: button text in normal case.
- bole 1.1.2: "Learn more" links in normal case.
- bole 1.1.1: stats show in 2 columns on mobile.

- bole 1.1.0: new look based on demo.terminal.africa. Hind font, Terminal orange and cream, black sticky header with site name, photo hero with split headline, rounded card grids for services, steps and FAQ, dark CTA panel, black footer. New optional photo fields on Hero and How it works. The header is no longer copied per site on activation, so header changes in future updates reach every site.

## 2026-12-05

- bole 1.0.0: first version of the base theme, rebuilt from the TAD Global Connects theme ("Terminal Partner Sites" 1.0.0). Header Log in / Sign up and all quote, book and track buttons now come from the per-site App URL. TAD-specific fallback text removed. Contact form reads a WPForms shortcode from Site Settings.
- thub-core 1.0.0: new plugin. Holds the Site Settings page (now with App URL, contact form and legal tabs), the Services post type and the shared Privacy Policy and Terms of Use, with country and data protection law set per site.
