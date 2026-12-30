# 9000 Security

Status: Accepted · Date: 2026-12-30

Everything security-related lives here. A major change that overrules this file takes the next free number (9001, 9002…).

## Unescaped shortcode content

Shortcode content is unescaped (`|raw`) in `templates/shortcodes/`, so editors can write HTML. Only trusted users should have page-edit rights. Documented in the shortcode templates.

## Hadron's `[h5p]` shortcode (upstream)

Not fixed here; it lives in Hadron. `shortcodes/H5PShortcode.php` concatenates the `h5pembedrootpath` setting, the `id` and the `url` parameter into the iframe `src` without escaping, and accepts non-HTTP URLs. Editors and admins can inject attribute-breaking or `javascript:` values. This theme does not alter Hadron's code, so only trusted editors and admins should use the H5P shortcode. On hold: low priority, not reported upstream for now.

## Hadron's `[button]` shortcode (upstream)

Not fixed here; it lives in Hadron. `shortcodes/ButtonShortcode.php` writes the `url`, `target`, `style`, `classes` and `label` parameters straight into the anchor's HTML attributes without escaping. Editors can inject attribute-breaking values. Editors are already trusted with raw HTML through the `[col]` and `[two_col]` shortcodes, so the risk is limited. This theme does not alter Hadron's code. On hold: low priority, not reported upstream for now.

## H5P embed URL accepts HTTP (intentional)

The `h5pembedrootpath` setting allows both `http://` and `https://`. No HTTPS-only restriction is applied, on purpose.

## Fixed in this theme

- The `col` shortcode uses `left` for any value other than `left` or `right`.
- Oembed links only accept `http(s)` URLs.
- A clear error is thrown if the Hadron parent theme is missing (checked live).
