# Lekki

A classic WordPress theme for T-Hub customer sites, based on Forma Studio 0.11.3 (GPL).
Forma's own design controls stay in place; Lekki adds the T-Hub site variables from the
T-Hub Core plugin.

Requires WordPress 6.4+, PHP 7.4+ and the network-activated **T-Hub Core** plugin (1.1.0+).

## What comes from T-Hub Core (Site Settings)

| Setting | Where it shows |
| --- | --- |
| Announcement text | Bar above the header |
| Phone, email, address, social links | Footer, `[thub_contact]` |
| App URL (override) | Log in / Sign up buttons and every `#book`, `#quote`, `#track`, `#login`, `#signup` link |
| Contact form shortcode (WPForms) | `[thub_contact]` on the Contact page |
| Legal name, country, data law | `[thub_legal type="privacy"]` and `[thub_legal type="terms"]` |
| Services (post type) | `[thub_services]` and the footer Services column |

## Design controls (Customizer)

Appearance > Customize > Forma panels: brand text, colours, fonts, hero copy and image,
header contact button (off by default), footer credit (off by default). These are per site.

## On activation

Creates Home (landing layout, set as front page), About, Services, Contact, Privacy Policy and
Terms of Use, and a Main menu (Services, About, Contact, Track shipment) if the primary menu is
empty. Existing pages with those slugs are left alone.

## Shortcuts

Use `#book`, `#quote`, `#track`, `#login` or `#signup` as a link URL in any button or menu item.
They resolve to app.<site domain> with the right path.

## Notes

- All interface text and Customizer labels are in English (Forma shipped in Italian). The text domain is still `forma-studio`.
- WooCommerce and blog layouts from Forma are kept but are not part of the T-Hub setup.
- Every section is a block pattern under "T-Hub sections", and whole pages are under "T-Hub full pages". Both are cut from the layouts in `patterns/`. A child theme lists its own sections with the `thub_lekki_section_patterns` filter (see `inc/sections.php`).
