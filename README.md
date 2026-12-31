# Hadron Ewbree Additions (Grav child theme of Hadron)

Overrides built as a child theme of [Hadron](https://github.com/Crabston/grav-theme-hadron) (which is itself a
child theme of Quark 2). No files inside `user/themes/hadron/` or `user/themes/quark2/`
need to be modified, so GPM updates for those themes stay clean.

Decisions, deviations and security notes are in [docs/](docs/README.md).

## What it changes

| Change | Where |
| --- | --- |
| Light mode forced and set as default; old saved dark preference ignored. Intentional for now, the toggle will return later | `js/theme-toggle.js` + `theme-mode: light` in `hadron-ewbree-additions.yaml` + blueprint default `light` |
| Appearance toggle hidden from navbar and mobile menu (intentional, to return later) | empty `templates/partials/theme-toggle.html.twig` (+ `.theme-toggle` CSS rule) |
| No logo set + hide title off → site title instead of grav-logo.svg | `templates/partials/logo.html.twig` (adapted from Hadron's logo partial) |
| Active navbar item gets a white pill instead of the dark one. Should become a toggle later | `css/hadron-ewbree-additions/navbar.css` |
| External menu links (Contact → socials) open in a new tab (intentional, make it a toggle later.) | `templates/macros/macros.html.twig` |


## Additions tab

Theme Settings has an **Additions** tab at the end, after Features. Anything this theme adds to or extends from Hadron goes there:

- **Colors:** background override and background color, navbar override and navbar color, footer override and footer color.
- **Layout:** Full Width and Page Width.
- **Header:** the "Logo and title above menu" toggle.

Accent color and the other header and branding settings stay under Appearance, where Hadron has them. New settings for Hadron go in this tab.

Toggles in this theme need `options` and `validate` in the blueprint, or the settings page breaks. See [docs/notes.md](docs/notes.md).


## Install

The theme folder must be named `hadron-ewbree-additions` (the slug in `blueprints.yaml` and the
class name `HadronEwbreeAdditions` in `hadron-ewbree-additions.php` must match it).

```bash
cd /path/to/grav
git clone <this-repo> user/themes/hadron-ewbree-additions
```

Then either:

- Admin → Themes → **Hadron Ewbree Additions** → Activate, or
- set `system.pages.theme: hadron-ewbree-additions` in `user/config/system.yaml`.


### Carry over your existing theme settings

Theme settings are stored per theme, so Hadron's settings do not follow automatically. If
`user/config/themes/hadron.yaml` exists, copy it over so your favicon, logos, header options
and any custom menu items come with you:

```bash
cp user/config/themes/hadron.yaml user/config/themes/hadron-ewbree-additions.yaml
```

The copied file normally contains only settings (no `streams:` key — that lives in the
theme's own `hadron-ewbree-additions.yaml` and must stay there). If you never changed a setting, there
is nothing to copy for it. Note that `theme-mode` is forced to light by this theme regardless of
any copied value.

Finally clear the cache (Admin → Dashboard → Clear Cache, or `bin/grav clear-cache`) and hard-refresh the site (CTRL + F5).


## How the inheritance works

Two pieces make a grandchild theme work:

1. `streams` in `hadron-ewbree-additions.yaml` registers `theme://` with prefixes in order:
   `user/themes/hadron-ewbree-additions`, `user/themes/hadron`, `user/themes/quark2`.
   This is what lets plain includes and asset URLs fall through two levels.
2. `hadron-ewbree-additions.php` extends `Hadron` and exposes Hadron's templates as the `@hadron`
   Twig namespace. Hadron's own `onTwigLoader()` already exposes Quark 2 as `@quark2`.

`theme://` is searched child-first. A file in this theme with the same path as one in Hadron or Quark 2 replaces that file, for example `js/theme-toggle.js` and `templates/macros/macros.html.twig`. A file that exists only in this theme, such as `css/hadron-ewbree-additions.css`, is added alongside the parent files. Hadron's base template loads `theme://css/custom.css`, so a `css/custom.css` placed in this theme is picked up as the site's own stylesheet.


## What this theme adds

Everything below is an addition or change this theme makes on top of Hadron. Hadron's own
features are not listed here. Settings this theme adds are in the Additions tab (see above).

- **Light mode forced:** `js/theme-toggle.js` forces light on every page load and clears the
  `quark2-theme` localStorage key (only that key) so a saved dark preference cannot stick.
  The toggle is hidden on purpose and will return later.
- **Theme toggle hidden:** empty `templates/partials/theme-toggle.html.twig` plus the
  `.theme-toggle` CSS rule. Intentional for now.
- **Logo fallback:** when no logo is set and Hide Title is off, the site title is shown
  instead of `grav-logo.svg` (`templates/partials/logo.html.twig`).
  The fallback uses `theme_var('hide_title')` so the Hide Title option works.
- **External menu links open in a new tab:** `templates/macros/macros.html.twig`. Intentional.
- **Navbar active item:** white pill instead of the dark one (`css/hadron-ewbree-additions/navbar.css`).
- **Stacked navbar (addition, not in Hadron `main`):** Theme Settings → Additions →
  "Logo and title above menu". When on, the logo and title sit above the menu instead of beside
  it. Handled in `templates/partials/logo.html.twig` (`navbar-stacked-marker`) and styled by the
  `.navbar:has(.navbar-stacked-marker)` rules in `css/hadron-ewbree-additions/navbar.css`. Default off.
- **Page width:** `full-width` or `page-width` (800–3600 px) under Theme Settings → Additions
  → Layout. `css/hadron-ewbree-additions.css` applies it through the `--page-width` variable set by the PHP class.
- **Colors:** Theme Settings → Additions → Colors - Light Mode holds the background color (`--page-bg`, default `#eaeaea`, used only when Background Override is on, default off) and the footer color (`--footer-bg`, default `#d1d1d1`, used only when Footer Override is on, default off). `css/hadron-ewbree-additions/colors.css` holds the CSS that depends on these settings. The accent color is Hadron's own setting and is not handled in this theme's CSS.
- **Navbar color:** Theme Settings → Additions → Colors - Light Mode holds the Navbar Override toggle (default off) and the Navbar Color (`--navbar-bg`, default `#d1d1d1`). The navbar color is only applied when the override is on.
- **Shortcodes:** `[two_col]` and `[col side="left|right"]` in `templates/shortcodes/`, styled by
  `css/hadron-ewbree-additions/two-col.css`. Requires the shortcode-core plugin; see
  `templates/shortcodes/README.md` for registration.
- **Extra JavaScript:** `js/hadron.js` is loaded on every page by `hadron-ewbree-additions.php`.
  It handles header scroll, parallax, the mobile menu and oembed cards, with the security
  fixes applied. Removing it breaks the mobile menu, so leave it in place. Test later for
  duplication with Hadron's own scripts.
- **Styling copied from Hadron:** `css/hadron-ewbree-additions.css` and `css/hadron-ewbree-additions/*.css` were copied from the
  live Hadron theme on 2026-11-19. They overlap with Hadron's rules. Edit them here from now on.
  Some colors are still hardcoded; see [docs/adr/0002-design-deviations.md](docs/adr/0002-design-deviations.md#8-hardcoded-colors).
- **Language files:** `languages/en.yaml` is copied from Hadron so the theme settings labels
  resolve in Admin. Without it, the blueprint tabs and fields show "Title"/"Label" placeholders.
- **Language switcher off:** disabled in `hadron-ewbree-additions.yaml` because the site is
  monolingual. If you add a language later, enable it under Theme Settings → Features.


## Notes

- If a Quark 2 partial is ever reported as "not defined", copy that single file from `user/themes/quark2/templates/` into the same path here.
  The empty `partials/theme-toggle.html.twig` is an example of exactly that fix.
- `templates/macros/macros.html.twig` and `templates/partials/logo.html.twig` are copies of Hadron's upstream files.
  After a Hadron update, diff them against `user/themes/hadron/templates/` and re-apply the additions above if the upstream files changed.


## Security

See [docs/adr/9000-security.md](docs/adr/9000-security.md).
