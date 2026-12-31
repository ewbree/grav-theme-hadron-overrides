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

        $backgroundVar = '';
        if (in_array($this->config->get('theme.background-custom-color'), [true, 1, '1', 'enabled'], true)) {
            $background = (string) $this->config->get('theme.background-color', '#eaeaea');
            if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $background)) {
                $background = '#eaeaea';
            }
            $backgroundVar = ' --page-bg: ' . $background . ';';
        }

        $navbarVar = '';
        if (in_array($this->config->get('theme.navbar-custom-color'), [true, 1, '1', 'enabled'], true)) {
            $navbar = (string) $this->config->get('theme.navbar-color', '#d1d1d1');
            if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $navbar)) {
                $navbar = '#d1d1d1';
            }
            $navbarVar = ' --navbar-bg: ' . $navbar . ';';
        }

        $footerVar = '';
        if (in_array($this->config->get('theme.footer-custom-color'), [true, 1, '1', 'enabled'], true)) {
            $footer = (string) $this->config->get('theme.footer-color', '#d1d1d1');
            if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $footer)) {
                $footer = '#d1d1d1';
            }
            $footerVar = ' --footer-bg: ' . $footer . ';';
        }

        $this->grav['assets']->addInlineCss(':root { --page-width: ' . $width . ';' . $backgroundVar . $navbarVar . $footerVar . ' }');
        $this->grav['assets']->add('theme://js/hadron.js');
        $this->grav['assets']->addCss('theme://css/hadron-ewbree-additions.css', 87);
    }
}
