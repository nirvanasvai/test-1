<?php

namespace App;

use Smarty;

class View
{
    private static ?Smarty $smarty = null;

    public static function getSmarty(): Smarty
    {
        if (self::$smarty === null) {
            self::$smarty = new Smarty();
            self::$smarty->setTemplateDir(dirname(__DIR__) . '/templates');
            self::$smarty->setCompileDir(dirname(__DIR__) . '/templates_c');
            self::$smarty->setCacheDir(dirname(__DIR__) . '/cache');
        }

        return self::$smarty;
    }

    public static function render(string $template, array $data = []): void
    {
        $smarty = self::getSmarty();

        foreach ($data as $key => $value) {
            $smarty->assign($key, $value);
        }

        $smarty->display($template);
    }
}
