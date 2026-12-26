<?php

namespace App\Support\Theory;

class TheoryImage
{
    public static function storedName(string $source): string
    {
        $path = html_entity_decode($source, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return str_replace(' ', '-', basename($path));
    }

    public static function publicPath(string $source): string
    {
        return trim((string) config('theory.image_directory'), '/').'/'.self::storedName($source);
    }
}
