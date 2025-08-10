<?php
class Template
{
    public static function base()
    {
        $basepath = Container::instance()->resolve(Config::class)->get('templates');

        if (!file_exists($basepath)) {
            throw new Exception('해당 경로를 찾을 수 없습니다.');
        }

        return $basepath;
    }

    public static function load($name)
    {
        include_once static::get($name);
    }

    public static function get($name) {
        $target_path = static::base() . DIRECTORY_SEPARATOR . ltrim($name, DIRECTORY_SEPARATOR);

        if (!file_exists($target_path)) {
            throw new Exception('해당 경로를 찾을 수 없습니다.');
        }

        return $target_path;
    }
}
