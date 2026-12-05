# T-Hub themes

WordPress themes and the shared core plugin for T-Hub customer sites on the Terminal Africa Multisite network.

| Folder | What it is | Upload in |
| --- | --- | --- |
| `themes/bole/` | Bole: its own layouts and look (photo hero, navy and orange, Plus Jakarta Sans). A child theme of Lekki, so Lekki must be installed too. Layout inspired by Roofing Maintenance Company by ScintillawpThemes (GPL) | Network Admin > Themes |
| `themes/lekki/` | Lekki, the main theme: editable pages, T-Hub blocks, Customizer design settings. Based on Forma Studio | Network Admin > Themes |
| `plugins/thub-core/` | T-Hub Core: Site Settings page, Services, shared legal text | Network Admin > Plugins |

The theme controls how a site looks. T-Hub Core holds what a site has (contact details, app link, services, legal text), so that content stays put if a site ever changes theme.

## Build the upload zips

```
bin/build.sh
```

This writes `dist/bole-<version>.zip`, `dist/lekki-<version>.zip` and `dist/thub-core-<version>.zip`.

## Install on the network (once)

1. Network Admin > Plugins: make sure ACF Pro is network-activated.
2. Network Admin > Plugins > Add New > Upload: upload `thub-core-<version>.zip`, then **Network Activate**.
3. Network Admin > Themes > Add New > Upload: upload `lekki-<version>.zip` and `bole-<version>.zip`, then **Network Enable** both (not activate). Bole needs Lekki installed.

## Set up a customer site

1. Appearance > Themes: activate **Lekki** or **Bole**. Starter pages and the main menu are created automatically.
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
