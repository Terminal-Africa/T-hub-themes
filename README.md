# T-Hub themes

WordPress themes and the shared core plugin for T-Hub customer sites on the Terminal Africa Multisite network.

| Folder | What it is | Upload in |
| --- | --- | --- |
| `themes/bole/` | Bole: its own layouts and look (photo hero, navy and orange, Plus Jakarta Sans). A child theme of Lekki, so Lekki must be installed too. Layout inspired by Roofing Maintenance Company by ScintillawpThemes (GPL) | Network Admin > Themes |
| `themes/atmosphere/` | Atmosphere: black and white, minimalist, with full-width photos and very large condensed headlines (Archivo). A child theme of Lekki, so Lekki must be installed too | Network Admin > Themes |
| `themes/apapa/` | Apapa: green with lime accents, a dark hero with sliding headlines, rounded cards and a services grid with one large card. A child theme of Lekki, so Lekki must be installed too | Network Admin > Themes |
| `themes/lekki/` | Lekki, the main theme: editable pages, T-Hub blocks, Customizer design settings. Based on Forma Studio | Network Admin > Themes |
| `plugins/thub-core/` | T-Hub Core: Site Settings page, Services, shared legal text | Network Admin > Plugins |

The theme controls how a site looks. T-Hub Core holds what a site has (contact details, app link, services, legal text), so that content stays put if a site ever changes theme.

## How updates reach the network

1. Merge a change to `main`. If a theme or plugin version went up, GitHub Actions builds the zips and publishes a release.
2. WordPress checks for it about twice a day. To see it right away, open Network Admin > Dashboard > Updates and click **Check again**.
3. Click **Update**. If T-Hub Core is in the list, update it before the themes. An update reaches every site using that theme.

Rules for a change:

- Raise `Version` in the theme's `style.css` (or in both places in `thub-core.php`) and add a line to `CHANGELOG.md` like `- lekki 1.9.2: what changed`. That line becomes the release note. The pull request check fails if the version was not raised.
- A new theme needs `Author: Terminal Africa` and `Update URI: https://github.com/Terminal-Africa/T-hub-themes` in `style.css`. Upload it by hand once, then updates come from GitHub.
- To undo a bad update, revert the change on GitHub with a higher version number, then update again.

If the repo is private, WordPress needs a GitHub token: create a fine-grained token with read-only **Contents** access to this repo only, and add `define( 'THUB_GITHUB_TOKEN', '...' );` to `wp-config.php` on the server. Never commit it. Network Admin shows a warning if checks stop working, for example when the token expires.

## Build the upload zips

Only needed for the first install of a theme or plugin.

```
bin/build.sh
```

This writes `dist/apapa-<version>.zip`, `dist/atmosphere-<version>.zip`, `dist/bole-<version>.zip`, `dist/lekki-<version>.zip` and `dist/thub-core-<version>.zip`.

## Install on the network (once)

1. Network Admin > Plugins: make sure ACF Pro is network-activated.
2. Network Admin > Plugins > Add New > Upload: upload `thub-core-<version>.zip`, then **Network Activate**.
3. Network Admin > Themes > Add New > Upload: upload `lekki-<version>.zip`, `bole-<version>.zip`, `atmosphere-<version>.zip` and `apapa-<version>.zip`, then **Network Enable** them (not activate). Bole, Atmosphere and Apapa need Lekki installed.

## Set up a customer site

1. Appearance > Themes: activate **Lekki**, **Bole**, **Atmosphere** or **Apapa**. Starter pages and the main menu are created automatically.
2. Site Settings: fill in contact details, the WPForms shortcode and the legal details. The app address is worked out automatically as `app.<site domain>`; only set **App URL** to override it.
3. Appearance > Customize > Lekki: design: colours, button colours, fonts, sizes, corner radius, header and footer. Site Identity: upload the logo.
4. Edit page text directly in the page editor. Services are edited under Services; contact details and legal details in Site Settings.

Full onboarding steps will live in `docs/onboarding.md`.

## Link shortcuts

Any button or menu link accepts these, and they point at the site's app, which is `https://app.<site domain>` unless Site Settings > App URL overrides it:

| Type | Goes to |
| --- | --- |
| `#book` | App URL `/shipments/book` |
| `#quote` | App URL `/quotes` |
| `#track` | App URL `/track` |
| `#login` | App URL `/auth/login` |
| `#signup` | App URL `/auth/register` |

Site paths like `/contact/` get the site's address in front automatically. 
