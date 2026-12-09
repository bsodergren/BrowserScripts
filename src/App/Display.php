<?php

/**
 * personal Website for Video files.
 */

namespace BrowserScripts;

use UTMTemplate\Render;

class Display
{
    public static function render($htmlContent)
    {
        echo self::Header();
        echo $htmlContent;
        echo self::Footer();

    }

    public static function Header($body = false)
    {

        $header = Render::return('base/header/header');

        return $header;
    }

    public static function Footer($body = false)
    {

        $header = Render::return('base/footer/footer');

        return $header;
    }
}
