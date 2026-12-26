# TODO

## Open

- [ ] **Colors:** hardcoded `#eaeaea` (html background) and `#d1d1d1` (footer, navbar) in
  `css/custom.css` ignore `accent-color`. To be fixed on a new branch later.
- [ ] **Duplicate CSS:** check `css/custom.css` and `css/custom/*.css` against
  `user/themes/hadron/css/` on the live site and list the overlapping rules.
- [X] **Live test, mobile menu:** verify the mobile menu still works after the `js/hadron.js`
  changes.
  - hadron.js has to exist. Menu otherwise breaks 100%
- [X] **Live test, missing Hadron:** on a copy only, rename `user/themes/hadron` and confirm the
  clear error from `hadron-ewbree-changes.php` appears.
  - PHP does not appear. But it does clearly note that Hadron is missing.
- [X] **Push and merge:** push `Security-fixes`, then merge into `main` (human action).

## Later features

- [ ] **Light/dark theme toggle:** bring back the appearance toggle. Currently light is forced in
  `js/theme-toggle.js`, the toggle partial is empty, and `.theme-toggle` is hidden.
- [ ] **Navbar pill color as a toggle:** make the active navbar item colour a theme setting
  instead of hardcoded in `css/custom/navbar.css`.
- [ ] **External links new-tab as a toggle:** make "open external menu links in a new tab" a theme
  setting instead of always on in `templates/macros/macros.html.twig`.

## Upstream (outside this repo)

- [ ] **Hadron `[h5p]` shortcode escaping:** report to Crabston/grav-theme-hadron.
  `H5PShortcode.php` does not escape `h5pembedrootpath`, `id` or `url`. Documented in the
  README Security section.
