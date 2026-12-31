# 0003 Colors

Status: Accepted · Date: 2026-12-30

## Context

Hadron ships an accent color (`accent-color`, default `#242424`) and its own page, navbar and footer colors. This theme adds settings for the page background, the navbar and the footer, which Hadron does not ship as settings.

## Decision

- **Accent color** is left as Hadron ships it, default `#242424`, under Theme Settings → Appearance. Admins can pick any color, such as blue. Links follow the accent color, since the theme does not hardcode them.
- **Background:** the background override (`background-custom-color`) is off by default. When it is on, the background color (`--page-bg`, default `#eaeaea`) is used. When it is off, the page keeps Quark 2's background.
- **Footer:** the footer override (`footer-custom-color`) is off by default. When it is on, the footer color (`--footer-bg`, default `#d1d1d1`) is used. When it is off, the footer keeps Quark 2's background.
- **Navbar:** the navbar override (`navbar-custom-color`) is off by default. When it is on, the navbar color (`--navbar-bg`, default `#d1d1d1`) is applied. It is set on Quark 2's own `--q2-nav-bg` variable, so the header rules stay Quark 2's and only the color changes. When it is off, the navbar keeps Quark 2's translucent header.
- These overrides apply in light mode only (`:root[data-theme="light"]`), matching the "Colors - Light Mode" section. Dark mode keeps Quark 2's colors, leaving room for separate dark-mode settings.
- Admin-driven color CSS lives in [0004](0004-css.md).

## Consequences

- Not all colors in the CSS are settings yet. See [0002, item 8](0002-design-deviations.md#8-hardcoded-colors).
- The override defaults (off) keep Quark 2's look. Item 5 in [0002](0002-design-deviations.md) asks for Hadron's look by default, which is still open.
