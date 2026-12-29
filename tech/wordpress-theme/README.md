# Frosty Fleet WordPress theme

A simple, wintry blog theme for ff16.org: newest posts first, an icicle-fringed
header that echoes the fleet logo, and harbor-navy and ice colors that match the
Notice of Race. It's a block theme, so you change the header, footer, sidebar
and colors in **Appearance → Editor**, without touching code.

![screenshot](frosty-fleet/screenshot.png)

## Install on ff16.org

1. Build the zip (from this folder):
   ```sh
   rm -f dist/frosty-fleet.zip && mkdir -p dist && zip -r dist/frosty-fleet.zip frosty-fleet -x '*.DS_Store'
   ```
2. WordPress admin → **Appearance → Themes → Add New Theme → Upload Theme** →
   choose `dist/frosty-fleet.zip` → **Install Now**.
3. Click **Live Preview** first to check it, then **Activate**.

Requires WordPress 6.6 or newer. Tested on 7.2.

## After activating: one-time setup (about 5 minutes)

- **Logo.** It should carry over from the current theme. If the header shows
  an empty logo box instead: Appearance → Editor → Patterns → Header → click
  it → pick `FFLogo.png` from the Media Library. It also becomes the
  browser-tab icon.
- **Menu.** The header menu lists your Pages until you make a menu. To choose
  the links yourself (for example Notice of Race, Scoreboard, About), click the
  menu in the header in the Editor and add items. The scoreboard is an
  external link.
- **Footer text.** Appearance → Editor → Patterns → Footer. It's editable text.
- **Sidebar widgets.** The sidebar is the "Sidebar" template part (search,
  recent posts, recent comments, categories, archives). Edit it in the same
  place. Old classic widgets from the previous theme do not carry over.

## What's included

| Feature | Where |
| --- | --- |
| Latest post highlighted on the front page | automatic |
| "Uncategorized" label hidden on the public site | automatic |
| **Night Watch** dark style | Editor → Styles → Browse styles |
| **Notice** box for race-day updates and postponements | select a Paragraph or Group → Styles → Notice |
| **Race report** pattern: conditions, results table, next race | in a post, + → Patterns → Frosty Fleet |
| **Wide page (no sidebar)** template for the NOR and schedules | Page settings → Template |
| Styled PDF download boxes, tables, quotes, comments | automatic |

Fonts (Fraunces, Public Sans) are bundled in the theme, so pages make no
Google Fonts requests.

## Files

- `theme.json`: colors, fonts, spacing, block styles
- `style.css`: the icicle header, cards, sidebar, footer
- `templates/`, `parts/`: page layouts (index, single, page, archive, search, 404) and header, footer, sidebar
- `patterns/race-report.php`, `styles/night-watch.json`, `functions.php`

Edits you make in the Site Editor are saved in the WordPress database and
override these files. To return to the theme's version, open the template →
⋮ → **Reset**.
