# Notes

Practical findings that are not decisions. Decisions go in [adr/](adr/).

## Theme settings: toggles need `options` and `validate`

Date: 2026-12-30

A toggle in `blueprints.yaml` without `options` and `validate` broke the Theme Settings page. The page spun forever, and the browser console showed `Uncaught Error: https://svelte.dev/e/each_key_duplicate`. This happened with two different key names, and whether the toggle sat in Colors or Layout did not matter.

The same toggle with `options` and `validate` works in both sections. A `select` dropdown with `options` also worked.

Rule for toggles in this theme: copy the Full Width block, with `highlight`, `default`, `options` (`1` and `0`) and `validate: type: bool`.

The exact cause in the admin code is not confirmed. The error and the tests above are the evidence.

Saved values: the dropdown stored the text `enabled` or `disabled`. The toggle stores `true` or `false`. The PHP accepts both, so older settings still work.
