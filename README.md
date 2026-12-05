# T-Hub themes

WordPress themes and the shared core plugin for T-Hub customer sites on the Terminal Africa Multisite network.

| Folder | What it is | Upload in |
| --- | --- | --- |
| `themes/bole/` | Bole, the base block theme (from the TAD Global Connects design) | Network Admin > Themes |
| `plugins/thub-core/` | T-Hub Core: Site Settings page, Services, shared legal text | Network Admin > Plugins |

The theme controls how a site looks. T-Hub Core holds what a site has (contact details, app link, services, legal text), so that content stays put if a site ever changes theme.

## Build the upload zips

```
bin/build.sh
```

This writes `dist/bole-<version>.zip` and `dist/thub-core-<version>.zip`.

## Install on the network (once)

1. Network Admin > Plugins: make sure ACF Pro is network-activated.
2. Network Admin > Plugins > Add New > Upload: upload `thub-core-<version>.zip`, then **Network Activate**.
3. Network Admin > Themes > Add New > Upload: upload `bole-<version>.zip`, then **Network Enable** (not activate).

## Set up a customer site

1. Appearance > Themes: activate **Bole**. Starter pages, six services and the main menu are created automatically.
2. Site Settings: fill in contact details, **App URL** (e.g. `https://app.example.com`), the WPForms shortcode and the legal details.
3. Appearance > Editor > Styles: set colours and fonts. Site Identity: upload the logo.
4. Edit the page copy in each section block and the services under Services.

Full onboarding steps will live in `docs/onboarding.md`.

## Link shortcuts in block fields

Any button URL field accepts these, and they point at the site's app:

| Type | Goes to |
| --- | --- |
| `#book` | App URL `/shipments/book` |
| `#quote` | App URL `/quotes` |
| `#track` | App URL `/track` |
| `#login` | App URL `/auth/login` |
| `#signup` | App URL `/auth/register` |

Site paths like `/contact/` get the site's address in front automatically. If App URL is empty, the shortcuts go to the Contact page.
