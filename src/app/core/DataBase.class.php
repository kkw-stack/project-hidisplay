<?php

class DataBase
{
    private $config;
    private $main;
    private $withdraw;

    public function __construct(Config $config)
    {
        $this->config = $config->get('database');
        $this->main = new MysqliDb($this->config['main']);
        $this->withdraw = new MysqliDb($this->config['withdraw']);
    }

    public static function startTransaction($type = '')
    {
        Container::instance()->resolve(DataBase::class)->getDB($type)->startTransaction();
    }

    public function getDB($type = 'main')
    {
        if (property_exists($this, $type)) {
            return $this->{$type};
        }

        return $this->main;
    }

    public static function rollback($type = '')
    {
        Container::instance()->resolve(DataBase::class)->getDB($type)->rollback();
    }

    public static function commit($type = '')
    {
        Container::instance()->resolve(DataBase::class)->getDB($type)->commit();
    }

    public static function now($type = '')
    {
        return Container::instance()->resolve(DataBase::class)->getDB($type)->now();
    }
}
