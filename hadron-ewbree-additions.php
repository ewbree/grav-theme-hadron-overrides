<?php

namespace Grav\Theme;

use Grav\Common\Grav;

/**
 * Child theme of Hadron (which itself extends Quark 2).
 *
 * This theme only exists to hold overrides. It does not re-implement Hadron:
 * the `streams` setting in hadron-ewbree-additions.yaml makes `theme://` fall through to Hadron
 * and Quark 2, and this class exposes Hadron's templates as the `@hadron`
 * Twig namespace (Hadron's own onTwigLoader() does the same for `@quark2`).
 */
class HadronEwbreeAdditions extends Hadron
{
    public static function getSubscribedEvents()
    {
        return [
            'onTwigLoader' => ['onTwigLoader', 0],
            'onAssetsInitialized' => ['onAssetsInitialized', 0],
        ];
    }

    public function onTwigLoader()
    {
        parent::onTwigLoader();

        // Expose Hadron's templates as the @hadron namespace.
        $parentThemePath = Grav::instance()['locator']->findResource('themes://hadron');
        if ($parentThemePath === false) {
            throw new \RuntimeException('Hadron Ewbree Additions requires the Hadron theme to be installed in user/themes/hadron.');
        }
        $this->grav['twig']->addPath($parentThemePath . DIRECTORY_SEPARATOR . 'templates', 'hadron');
    }

    public function onAssetsInitialized()
    {
        $fullWidth = (bool) $this->config->get('theme.full-width', false);
        $pageWidth = (int) $this->config->get('theme.page-width', 1500);
        $width = ($fullWidth || $pageWidth <= 0) ? '100%' : $pageWidth . 'px';

        $colors = $this->colorVar('background-custom-color', 'background-color', '#eaeaea', 'page-bg')
            . $this->colorVar('navbar-custom-color', 'navbar-color', '#d1d1d1', 'navbar-bg')
            . $this->colorVar('footer-custom-color', 'footer-color', '#d1d1d1', 'footer-bg')
            . $this->colorVar('background-custom-color-dark', 'background-color-dark', '#08090b', 'page-bg-dark')
            . $this->colorVar('navbar-custom-color-dark', 'navbar-color-dark', '#1d1f25', 'navbar-bg-dark')
            . $this->colorVar('footer-custom-color-dark', 'footer-color-dark', '#1d1f25', 'footer-bg-dark');

        $this->grav['assets']->addInlineCss(':root { --page-width: ' . $width . ';' . $colors . ' }');
        $this->grav['assets']->add('theme://js/hadron.js');
        $this->grav['assets']->addCss('theme://css/hadron-ewbree-additions.css', 87);

        $themeToggle = $this->config->get('theme.theme-toggle', true);
        if (in_array($themeToggle, [false, 0, '0', 'false', 'disabled', 'off'], true)) {
            $this->grav['assets']->addInlineCss('.theme-toggle { display: none !important; }');
            $this->grav['assets']->addInlineJs(
                "(function () {var d = document.documentElement;try {localStorage.removeItem('quark2-theme');} catch (e) {}var pref = d.getAttribute('data-theme-default') || 'auto';var dark = pref === 'dark' || (pref === 'auto' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);d.setAttribute('data-theme', dark ? 'dark' : 'light');d.setAttribute('data-theme-preference', pref);d.classList.toggle('dark', dark);})();",
                ['group' => 'head', 'priority' => 90]
            );
        }
    }

    /**
     * Returns the CSS custom property for a color override, or '' when the override is off.
     */
    private function colorVar(string $toggleKey, string $colorKey, string $default, string $varName): string
    {
        if (!in_array($this->config->get('theme.' . $toggleKey), [true, 1, '1', 'enabled'], true)) {
            return '';
        }

        $color = (string) $this->config->get('theme.' . $colorKey, $default);
        if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $color)) {
            $color = $default;
        }

        return ' --' . $varName . ': ' . $color . ';';
    }
}
