<?php
    require __DIR__ . '/../vendor/autoload.php';

    use ItvisionSy\SimpleORM\DataModel;

    class Items extends ItvisionSy\SimpleORM\DataModel {

        protected static $createdAtColumn = 'date';
        protected static $tableName = 'items';

        public static function connect() {
            Items::createConnection(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES \'UTF8\''));
        }
    }
