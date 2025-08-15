<?php
    require __DIR__ . '/../vendor/autoload.php';

    use ItvisionSy\SimpleORM\DataModel;

    class Users extends ItvisionSy\SimpleORM\DataModel {
        protected static $tableName = 'users';

        public static function connect() {
            Users::createConnection(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES \'UTF8\''));
        }
    }
