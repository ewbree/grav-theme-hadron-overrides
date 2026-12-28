# 0003 Colors

Status: Accepted · Date: 2026-12-28

## Context

Hadron ships an accent color (`accent-color`, default `#242424`) and its own page background. This theme adds a background color setting, which Hadron does not ship.

## Decision

- **Background color** is an addition, by design. It is set in Theme Settings → Appearance → Colors, with the default `#eaeaea`.
- **Accent color** is left as Hadron ships it, default `#242424`. Admins can pick any color, such as blue.
- Links follow the accent color, since the theme does not hardcode them.
- Admin-driven color CSS lives in [0004](0004-colors-css.md).

## Consequences

- Not all colors in the CSS are settings yet. See [0002, item 8](0002-design-deviations.md#8-hardcoded-colors).
