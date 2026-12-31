# 0002 Design deviations

Status: Living · Date: 2026-12-30

Where this theme alters Hadron. Items are numbered and kept. When one is resolved, mark it Done instead of deleting it.

Status values: **Open**, **In progress**, **Done**, **By design**.

| # | Item | Status | Action |
| --- | --- | --- | --- |
| 1 | Light-only mode: forced light, toggle hidden | Done | Restored Hadron's theme mode (Auto, Light, Dark) and the appearance toggle in the navbar and mobile menu. Removed the forced-light `js/theme-toggle.js` and the empty `templates/partials/theme-toggle.html.twig` override, so Quark 2's script and toggle partial load again; removed the `.theme-toggle` hide rule. A Show Theme Toggle switch in Additions → Layout (on by default) can hide it again. |
| 2 | External menu links open in a new tab | Open | Make it an admin toggle, off by default (Hadron's behavior). |
| 3 | Navbar active item is a white pill | Open | Make it an admin toggle, off by default (Hadron's active style). |
| 4 | Logo falls back to the site title | By design | Nobody would use Grav's default logo on a production site. |
| 5 | Footer and navbar background colors | In progress | Both are now settings in Additions → Colors - Light Mode and Colors - Dark Mode, each with an override that is off by default (Quark 2's look). Still to do: decide the default look (Hadron's), and whether the defaults should be Hadron's colors rather than `#d1d1d1`. |
| 6 | Duplicate CSS copied from Hadron (2026-11-19) | Done | Checked against live Hadron. Still needs further fixing: `body #header` padding `!important` overrides Hadron's scrolled header; `.hero` padding-top `!important` overrides Hadron's `#hero.hero`; `.img-row` is defined in both `homepage.css` and `images.css`. |
| 7 | Page width default 1500px | Open, outside `adr` | Adds to Hadron, but Hadron's container is 1200px. Change the default to 1200px on a new branch, not on `adr`. |
| 8 | Hardcoded colors (see below) | Open | Turn into settings or Hadron variables where they should follow the theme. |
| 9 | Site-specific CSS in the theme: `css/hadron-ewbree-additions/contact.css`, `featured.css`, `homepage.css`, `images.css`, `navbar.css` | Open | These belong to one website, not the theme. Owner to decide how to remove, alter or allow each as an exception. `navbar.css` also holds the stacked navbar addition, so it can't simply be deleted. `two-col.css` is not listed: it styles the `[two_col]` shortcode, an addition by design. |
| 10 | `!important` overrides of Hadron and Quark 2 rules | Open | On hold, for later. Replace with selectors that have enough specificity, so the overrides don't need `!important`. Known cases: `body #header` padding (`navbar.css`), `.hero` padding-top (`hadron-ewbree-additions.css`), `.container` max-width, and the `font-family` overrides on `body` and headings (`fonts.css`). |

## 8. Hardcoded colors

These are not settings yet:

- `css/hadron-ewbree-additions/navbar.css`: navbar title `black`, active item `#ffffff` with `#242424` text, header links `black`, dropdown background `#c9c9c9`.
- `css/hadron-ewbree-additions/contact.css`: contact button white on `#BB1C17`.
- `css/hadron-ewbree-additions/featured.css` and `css/hadron-ewbree-additions/homepage.css`: tile backgrounds `white`, text `black`.

Links are not hardcoded any more. They follow the accent color.
