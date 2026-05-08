<?php

class ComposerAutoloaderInit {
    private static $loader;

    public static function getLoader() {
        if (null !== self::$loader) {
            return self::$loader;
        }
        self::$loader = new stdClass();
        return self::$loader;
    }
}
