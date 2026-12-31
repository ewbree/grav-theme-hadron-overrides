# 0003 Colors

Status: Accepted · Date: 2026-12-31

## Context

Hadron ships an accent color (`accent-color`, default `#242424`) and its own page, navbar and footer colors. This theme adds settings for the page background, the navbar and the footer, which Hadron does not ship as settings. Both light and dark mode can be customized.

## Decision

- **Accent color** is left as Hadron ships it, default `#242424`, under Theme Settings → Appearance. Admins can pick any color, such as blue. Links follow the accent color, since the theme does not hardcode them.
- **Light mode** settings are under Additions → Colors - Light Mode and apply in light mode only (`:root[data-theme="light"]`):
  - **Background:** override (`background-custom-color`) off by default. When on, the background color (`--page-bg`, default `#eaeaea`) is used.
  - **Navbar:** override (`navbar-custom-color`) off by default. When on, the navbar color (`--navbar-bg`, default `#d1d1d1`) is set on Quark 2's own `--q2-nav-bg` variable, so the header rules stay Quark 2's and only the color changes.
  - **Footer:** override (`footer-custom-color`) off by default. When on, the footer color (`--footer-bg`, default `#d1d1d1`) is used.
- **Dark mode** settings are under Additions → Colors - Dark Mode and apply in dark mode only (`:root[data-theme="dark"]`):
  - **Background:** override (`background-custom-color-dark`) off by default. When on, the background color (`--page-bg-dark`, default `#08090b`) is used.
  - **Navbar:** override (`navbar-custom-color-dark`) off by default. When on, the navbar color (`--navbar-bg-dark`, default `#1d1f25`) is set on Quark 2's own `--q2-nav-bg` variable.
  - **Footer:** override (`footer-custom-color-dark`) off by default. When on, the footer color (`--footer-bg-dark`, default `#1d1f25`) is used.
- With the override off, each mode keeps Quark 2's own background, navbar and footer colors.
- Admin-driven color CSS lives in [0004](0004-css.md).

## Consequences

- Not all colors in the CSS are settings yet. See [0002, item 8](0002-design-deviations.md#8-hardcoded-colors).
- The override defaults (off) keep Quark 2's look. Item 5 in [0002](0002-design-deviations.md) asks for Hadron's look by default, which is still open.
