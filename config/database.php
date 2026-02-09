<?php
class Database {
    public static function connect(): PDO {
        return new PDO("mysql:host=localhost;dbname=tienda;charset=utf8","root","",[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    }
}