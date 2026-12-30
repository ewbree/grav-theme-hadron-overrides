# 0004 colors.css

Status: Accepted · Date: 2026-12-28

## Context

CSS that depends on the Colors settings was spread across files, which made it hard to keep track of.

## Decision

`css/hadron-ewbree-additions/colors.css` holds the CSS that depends on the Colors settings in Theme Settings → Appearance → Colors. It is imported from `css/hadron-ewbree-additions.css`. Currently it holds the background color (`--page-bg`) and the rules that let it show through.

## Consequences

- Other color CSS stays in its own files until it is moved deliberately. See [0002, item 8](0002-design-deviations.md#8-hardcoded-colors).
