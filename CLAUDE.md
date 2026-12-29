# CLAUDE.md

Repository for Cape Cod Frosty Fleet #16 (FF16), a winter dinghy racing fleet in
Beverly, Massachusetts. The public site, ff16.org, runs on WordPress.

## Layout

- `assets/`: brand assets (fleet logo `logo.png`, black on white, no transparency)
- `seasons/season-N-YYYY-YYYY/`: per-season documents (Notice of Race HTML, schedule card PDF)
- `tech/scoreboard/`: online scoreboard (Cloudflare Worker + D1 + Access, TypeScript/Hono)
- `tech/wordpress-theme/frosty-fleet/`: the "Frosty Fleet" WordPress block theme for ff16.org

## Scoreboard (`tech/scoreboard`)

Run commands from `tech/scoreboard`: `npm test`, `npm run typecheck`, `npm run dev`.
CI (`.github/workflows/scoreboard.yml`) tests every PR and deploys to Cloudflare
when a change merges to main. Its styling currently mimics ff16.org's old Twenty
Sixteen theme, not the Frosty Fleet theme.

## WordPress theme (`tech/wordpress-theme/frosty-fleet`)

A block theme (theme.json v3, HTML templates). It needs WordPress 6.6 or newer and is tested on 7.2.

- Design tokens live in `theme.json`: palette ink/navy/steel/rule/ice/frost/paper/flag,
  taken from the 2026–27 Notice of Race. Fonts are Fraunces for headings and Public Sans for body
  text, self-hosted in `assets/fonts/`; don't add Google Fonts requests.
- `style.css` holds the theme header plus custom CSS: the icicle header fringe (CSS mask),
  cards, sidebar, the snowbank edge on the footer. Use palette CSS variables, not hex values, so the
  `styles/night-watch.json` dark variation keeps working.
- `templates/*.html` and `parts/*.html` are block markup. After changing them, confirm
  every block opens valid in the Site Editor ("unexpected content" means the saved markup
  doesn't match what the block would generate).
- `functions.php` hides the default "Uncategorized" category on the front end. Most live posts
  are Uncategorized and have no featured image, so layouts must look right without either.
  In the editor, CSS hides the featured-image placeholder and the lone Uncategorized label.
- Build the installable zip from `tech/wordpress-theme`:
  `rm -f dist/frosty-fleet.zip && mkdir -p dist && zip -r dist/frosty-fleet.zip frosty-fleet -x '*.DS_Store'`
  (`dist/` is gitignored). Install via Appearance → Themes → Upload Theme. To update, re-upload
  and choose "Replace installed with uploaded".
- Local testing: Docker with the `wordpress`, `mariadb` and `wordpress:cli` images, mounting the
  theme folder into `wp-content/themes/frosty-fleet`. Run wp-cli commands with `--user=admin`
  when touching global styles.

## Notice of Race publishing

Paste the NOR HTML into a WordPress Custom HTML block. First replace
`REPLACE-WITH-LOGO-MEDIA-URL` with the logo's Media Library URL.

## Conventions

- Josh (Fleet Captain) is new to GitHub CI. Explain GitHub and Cloudflare steps as concrete click paths.
- Work on a branch and open a PR to `main`. Don't push to main directly.
