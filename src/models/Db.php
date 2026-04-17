<?php 

class Db {
    private static $instance;

    protected static function getInstance () {
        if (self::$instance == null) {
            try {
                self::$instance = new PDO("mysql:host=localhost:8889;dbname=socialxi", "root", "root");
                self::$instance -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (\Throwable $th) {
               echo $th->getMessage();
               die;
            }
        }
        return self::$instance;
    }

    protected static function disconnect(){
        self::$instance = null;
    }
}