# 0001 Child theme of Hadron

Status: Accepted · Date: 2026-12-30

## Context

Hadron is a child of Quark 2. Edits to their files would be lost on GPM updates.

## Decision

This theme only holds overrides. Nothing in `user/themes/hadron/` or `user/themes/quark2/` is edited. `streams` in `hadron-ewbree-additions.yaml` lets `theme://` fall through to both parents, and the `@hadron` Twig namespace exposes Hadron's templates.

## Consequences

- Parent theme updates stay clean.
- Overrides must be re-checked after a Hadron update.
- Admin-driven color CSS lives in `css/hadron-ewbree-additions/colors.css` ([0004](0004-css.md)).
- Settings this theme adds are in the Additions tab of Theme Settings, not in Hadron's tabs. New settings for Hadron go there too.
- `js/hadron.js` must stay in place. Removing it breaks the mobile menu (checked live).
- Custom CSS is split across several files. Whether to add a multi-file CSS setting is open; check existing plugins first.
- Idea, not started: a built-in two- or three-column layout feature, beyond the `[two_col]` shortcode.
