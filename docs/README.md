# Docs

Source of truth for the decisions and boundaries of this child theme. The main README shows what this repo adds to Hadron; these files hold the detail.

## Boundaries

**This theme is:** a personal child theme of Hadron for the AFVV site, with a few settings for layout, branding and colors.

**This theme is not:** a general-purpose or redistributable theme, a fork of Hadron, a dark-mode or multi-language theme, or a place for secrets.

## Rule for Hadron

1. Hadron ships it → leave it as is.
2. Hadron ships it and this theme alters it → discuss. Leave it out unless necessary; otherwise work around it so it adds rather than overrides. Record it in [0002](adr/0002-design-deviations.md).
3. Hadron does not ship it → an addition, by design.

Hadron leads. Defaults match Hadron unless a deviation is recorded.

## Index

| File | Status | Purpose |
| --- | --- | --- |
| [0001-child-theme.md](adr/0001-child-theme.md) | Accepted | Child theme, no edits to parent themes |
| [0002-design-deviations.md](adr/0002-design-deviations.md) | Living | Where this theme alters Hadron |
| [0003-colors.md](adr/0003-colors.md) | Accepted | Color settings |
| [0004-css.md](adr/0004-css.md) | Accepted | CSS overall: files, load order and the site's `custom.css` slot |
| [9000-security.md](adr/9000-security.md) | Accepted | Security |

A major change that overrules a file takes the next free number from 9001 onwards.

Practical findings that are not decisions (for example, what breaks the settings page) are in [notes.md](notes.md).
