# Hostellerie Marchal

A family hotel and restaurant on Lake Gérardmer, whose WordPress site grew in wp-admin for years: Elementor pages, PHP pasted into Code Snippets, settings and menus typed in by hand. This repo is that site taken over by [Loopress](https://loopress.dev), then redesigned from Git, without moving host or touching the content.

| Before: built in wp-admin | After: the same site, from this repo |
|---|---|
| ![The old home page: a full-width lake photo with a script-font welcome, gold buttons, three equal columns](screenshots/before-home.jpg) | ![The new home page: a large serif headline beside a tall lake photo, rates and menu as tables](screenshots/after-home.jpg) |

## The story, commit by commit

1. **Before** (`legacy/build.sh`). The site as the client built it, reproducible: Elementor 4.4.3 on Hello Elementor, five PHP snippets in Code Snippets (two shortcodes, a closing banner with hardcoded dates, the email sender name, XML-RPC off), a Contact Form 7 form, options, a static front page and two menus set by hand, photos in the media library. Nothing in it uses Loopress.
2. **Takeover**, following the documentation's [Take over an existing site](https://docs.loopress.dev/existing-site/) guide: `lps init`, `lps pull`, `lps app pull`, `lps theme pull`, then `lps option add` for the settings the client changed. Each step is its own commit.
3. **Redesign**, in Git: Twenty Twenty-Five with a Loopress child theme, Global Styles, the four Elementor pages rebuilt as files and taken over (same URLs, same IDs), the banner and hours snippets rewritten. Elementor stays installed, inactive.

## What's inside

| Resource | Where |
|----------|-------|
| The site before Loopress, and its content (pages, media, the form) | `legacy/build.sh`, `legacy/site.php` |
| Code Snippets, Contact Form 7, Elementor (inactive), Twenty Twenty-Five, pinned | `loopress.json` |
| The PHP snippets, now in Git | `snippets/` |
| Site title, tagline, date and time formats, front page, contact details (`hm_contact`) | `options/` |
| Menus (kept from the old theme, the new header lists its own links) | `menus/` |
| Pages: home, rooms, restaurant, contact, legal notice | `pages/` |
| Page template, header and footer | `theme/templates/`, `theme/parts/` |
| Global Styles (palette, Literata + Fira Sans) | `theme/twentytwentyfive-global-styles.json` |
| Theme CSS and the cropped photos | `theme/css/`, `theme/img/` |

## Deploy it on a site

On a fresh WordPress with Loopress Full, from the repo root. First rebuild the client's site (WP-CLI run from the site's root, or any command that runs WP-CLI against it):

```bash
WP="wp" legacy/build.sh
```

Then take it over and redesign it:

```bash
wp plugin deactivate elementor            # see "Limits": the takeover fails while it is active
lps plugin push --force --yes             # take over the plugins installed by hand: repeat until it prints "Plugins synced."
lps theme activate twentytwentyfive --yes # the child theme needs a block theme as its parent
lps push --overwrite --yes                # child theme (activated by loopress.json), Global Styles, pages taken over, snippets, options, menus
lps diff                                  # exits 0: the site matches the repo
```

`--overwrite` takes over the Elementor pages of the same slug and replaces the snippets the client typed in, both on purpose. The pages' Elementor data stays in the database, unused.

## Design

- **Who**: Claire and Thomas Marchal, fourth generation, 14 rooms and a 38-seat restaurant on the south shore of the lake. Visitors are couples and families planning a lake or ski stay, often on a phone, and locals booking Sunday lunch: they want rates, hours and how to get there.
- **Mood**: unhurried, rooted, clear.
- **Palette**: Paper `#F6F3EC` (background), Lake at dusk `#1E2A2F` (text), Fir `#2F4A3C` (headings, footer), Vosges sandstone `#9E4329` (links and buttons, the red stone of the region), Mist `#E3E8E4` (panels), Moss `#56635C` (secondary text). Every text pair is 5:1 or more.
- **Type**: Literata for headings, a book face with a display cut, light at large sizes, for a house with a story. Fira Sans for text and data, legible at small sizes for rates and hours. Both ship with Twenty Twenty-Five, so they are served from the theme.

## Limits

- **Elementor is taken over only while it is inactive.** `lps plugin push --force` fails with a 500 from Composer (`include(.../elementor/vendor/composer/../composer/InstalledVersions.php): Failed to open stream`) while Elementor is active. Once it is inactive, the same error still comes back on some runs: on a rebuilt site it took two or three runs before one printed "Plugins synced." Code Snippets and Contact Form 7 are taken over without trouble.
- **Pages taken over from Elementor keep rendering Elementor** while Elementor is active: it replaces the page content with its own data. Deactivating Elementor is what makes the files show.
- **Snippet IDs are per site.** The snippets are matched by ID, so `legacy/build.sh` resets the table's counter for a rebuilt site to get the IDs this repo holds. On another site with other IDs, `lps push` creates the snippets again next to the old ones: remove those with `lps snippet push --prune`.
- **A second `lps push` sends everything again** (pages, menus, options, snippets, a Composer run): use `lps diff` to check that nothing is left to do.
- **The child theme has no rollback snapshot on the site**: with its photos it is over the 1 MB snapshot limit, so `lps push` warns that the snapshot could not be stored.
- **Content is not in Git**: the Elementor data, the media library and the Contact Form 7 form come from `legacy/build.sh`.

## Photos

All from Wikimedia Commons, public domain or CC0: no attribution required, credited here anyway. `theme/img/` holds cropped copies, `legacy/build.sh` imports the originals.

| File | Source |
|------|--------|
| `theme/img/lake.jpg` (cropped) | [Lac Gerardmer.JPG](https://commons.wikimedia.org/wiki/File:Lac_Gerardmer.JPG) |
| `theme/img/room.jpg` (cropped) | [Mobilier français traditionnel - Chambre 1.jpg](https://commons.wikimedia.org/wiki/File:Mobilier_fran%C3%A7ais_traditionnel_-_Chambre_1.jpg) |
| `theme/img/munster.jpg` (cropped) | [Munster gratiné.jpg](https://commons.wikimedia.org/wiki/File:Munster_gratin%C3%A9.jpg) |
| `theme/img/tart.jpg` (cropped) | [Tarte aux myrtilles, L'Antigel, Les Menuires.jpg](https://commons.wikimedia.org/wiki/File:Tarte_aux_myrtilles,_L%27Antigel,_Les_Menuires.jpg) |
| `theme/img/postcard.jpg` | [Carte postale, Gérardmer, Le Lac au crépuscule.jpg](https://commons.wikimedia.org/wiki/File:Carte_postale,_G%C3%A9rardmer,_Le_Lac_au_cr%C3%A9puscule.jpg) |
| Before only, in the media library | [VOL - abord du lac de Gérardmer.JPG](https://commons.wikimedia.org/wiki/File:VOL_-_abord_du_lac_de_G%C3%A9rardmer.JPG) |

The hotel, its family, address, phone number and company details are invented.
