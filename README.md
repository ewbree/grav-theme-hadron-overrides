# Hadron Ewbree Changes (Grav child theme of Hadron)

Overrides built as a child theme of [Hadron](https://github.com/Crabston/grav-theme-hadron) (which is itself a
child theme of Quark 2). No files inside `user/themes/hadron/` or `user/themes/quark2/`
need to be modified, so GPM updates for those themes stay clean.

## What it changes

| Change | Where |
| --- | --- |
| Light mode forced and set as default; old saved dark preference ignored. Intentional for now, the toggle will return later | `js/theme-toggle.js` + `theme-mode: light` in `hadron-ewbree-changes.yaml` + blueprint default `light` |
| Appearance toggle hidden from navbar and mobile menu (intentional, to return later) | empty `templates/partials/theme-toggle.html.twig` (+ `.theme-toggle` CSS rule) |
| No logo set + hide title off → site title instead of grav-logo.svg | `templates/partials/logo.html.twig` (adapted from commit `7ae3656`) |
| Active navbar item gets a white pill instead of the dark one | `css/custom/navbar.css` |
| External menu links (Contact → socials) open in a new tab (intentional) | `templates/macros/macros.html.twig` |

## Install

The theme folder must be named `hadron-ewbree-changes` (the slug in `blueprints.yaml` and the
class name `HadronEwbreeChanges` in `hadron-ewbree-changes.php` must match it).

```bash
cd /path/to/grav
git clone <this-repo> user/themes/hadron-ewbree-changes
```

Then either:

- Admin → Themes → **Hadron Ewbree Changes** → Activate, or
- set `system.pages.theme: hadron-ewbree-changes` in `user/config/system.yaml`.

### Carry over your existing theme settings

Theme settings are stored per theme, so Hadron's settings do not follow automatically. If
`user/config/themes/hadron.yaml` exists, copy it over so your favicon, logos, header options
and any custom menu items come with you:

```bash
cp user/config/themes/hadron.yaml user/config/themes/hadron-ewbree-changes.yaml
```

The copied file normally contains only settings (no `streams:` key — that lives in the
theme's own `hadron-ewbree-changes.yaml` and must stay there). If you never changed a setting, there
is nothing to copy for it. Note that `theme-mode` is forced to light by this theme regardless of
any copied value.

Finally clear the cache (Admin → Dashboard → Clear Cache, or `bin/grav clear-cache`) and
hard-refresh the site.

### Clean up the old edits in Hadron

The live site currently carries its customisations inside `user/themes/hadron/`. Once the
new theme is active and verified, remove them so Hadron updates are clean:

- `user/themes/hadron/css/custom.css` (Hadron does not ship this file)
- `user/themes/hadron/css/custom/` (homepage.css, navbar.css, contact.css, images.css,
  featured.css)

Do this **after** activating `hadron-ewbree-changes`, so the site never loses its styling. If any
other files were added to `user/themes/hadron/` (extra templates, shortcodes, languages),
move them into the matching path here too.

If you also patched `user/themes/hadron/templates/partials/logo.html.twig` for the site-title
fallback, there is nothing to remove: the copy here shadows it. Leave it as-is, or restore it
during the next Hadron update.

## How the inheritance works

Two pieces make a grandchild theme work:

1. `streams` in `hadron-ewbree-changes.yaml` registers `theme://` with prefixes in order:
   `user/themes/hadron-ewbree-changes`, `user/themes/hadron`, `user/themes/quark2`.
   This is what lets plain includes and asset URLs fall through two levels.
2. `hadron-ewbree-changes.php` extends `Hadron` and exposes Hadron's templates as the `@hadron`
   Twig namespace. Hadron's own `onTwigLoader()` already exposes Quark 2 as `@quark2`.

Because `theme://` is searched child-first, `theme://css/custom.css`,
`theme://js/theme-toggle.js`, `templates/macros/macros.html.twig`, etc. in this theme
automatically shadow the same paths in Hadron and Quark 2.

## What this theme adds

Everything below is an addition or change this theme makes on top of Hadron. Hadron's own
features are not listed here.

- **Light mode forced:** `js/theme-toggle.js` forces light on every page load and clears the
  `quark2-theme` localStorage key (only that key) so a saved dark preference cannot stick.
  The toggle is hidden on purpose and will return later.
- **Theme toggle hidden:** empty `templates/partials/theme-toggle.html.twig` plus the
  `.theme-toggle` CSS rule. Intentional for now.
- **Logo fallback:** when no logo is set and Hide Title is off, the site title is shown
  instead of `grav-logo.svg` (`templates/partials/logo.html.twig`, from commit `7ae3656`).
  The fallback uses `theme_var('hide_title')` so the Hide Title option works.
- **External menu links open in a new tab:** `templates/macros/macros.html.twig`. Intentional.
- **Navbar active item:** white pill instead of the dark one (`css/custom/navbar.css`).
- **Stacked navbar (addition, not in Hadron `main`):** Theme Settings → Appearance → Header →
  "Logo and title above menu". When on, the logo and title sit above the menu instead of beside
  it. Handled in `templates/partials/logo.html.twig` (`navbar-stacked-marker`) and styled by the
  `.navbar:has(.navbar-stacked-marker)` rules in `css/custom/navbar.css`. Default off.
- **Page width:** `full-width` or `page-width` (800–3600 px) under Theme Settings → Appearance
  → Layout. `css/custom.css` applies it through the `--page-width` variable set by the PHP class.
- **Shortcodes:** `[two_col]` and `[col side="left|right"]` in `templates/shortcodes/`, styled by
  `css/custom/two-col.css`. Requires the shortcode-core plugin; see
  `templates/shortcodes/README.md` for registration.
- **Extra JavaScript:** `js/hadron.js` is loaded on every page by `hadron-ewbree-changes.php`.
  It handles header scroll, parallax, the mobile menu and oembed cards, with the security
  fixes applied. Removing it breaks the mobile menu, so leave it in place. Test later for
  duplication with Hadron's own scripts.
- **Styling copied from Hadron:** `css/custom.css` and `css/custom/*.css` were copied from the
  live Hadron theme on 2026-11-19. They overlap with Hadron's rules. Edit them here from now on.
  Colors are hardcoded and do not follow `accent-color` yet (to be fixed later).
- **Language files:** `languages/en.yaml` is copied from Hadron so the theme settings labels
  resolve in Admin. Without it, the blueprint tabs and fields show "Title"/"Label" placeholders.
- **Language switcher off:** disabled in `hadron-ewbree-changes.yaml` because the site is
  monolingual. If you add a language later, enable it under Theme Settings → Features.

## Notes

- If a Quark 2 partial is ever reported as "not defined", copy that single file from
  `user/themes/quark2/templates/` into the same path here. The empty
  `partials/theme-toggle.html.twig` is an example of exactly that fix.
- `templates/macros/macros.html.twig` and `templates/partials/logo.html.twig` are copies of
  Hadron's upstream files. After a Hadron update, diff them against
  `user/themes/hadron/templates/` and re-apply the additions listed above if the upstream
  files changed.

## Security

- **Shortcode content is unescaped (`|raw`)** in `templates/shortcodes/` so editors can write
  HTML. Only trusted users should have page-edit rights. Documented in the shortcode templates.
- **Hadron's `[h5p]` shortcode is unescaped (not fixed here, lives in Hadron):**
  `shortcodes/H5PShortcode.php` concatenates the `h5pembedrootpath` setting, the `id` and the
  `url` parameter into the iframe `src` without escaping, and accepts non-HTTP URLs. Editors and
  admins can inject attribute-breaking or `javascript:` values. This theme does not alter
  Hadron's code, so only trusted editors and admins should use the H5P shortcode until Hadron
  fixes it upstream.
- **H5P embed URL accepts HTTP (intentional):** the `h5pembedrootpath` setting allows both
  `http://` and `https://` addresses. No HTTPS-only restriction is applied, on purpose.
- **Fixed in this theme:** the `col` shortcode only accepts `left` or `right`; oembed links only
  accept `http(s)` URLs; table cell style parsing no longer throws on a missing `style`
  attribute; a clear error is thrown if the Hadron parent theme is missing.
