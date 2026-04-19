<?php
class Database
{

    public static $connection;
        //DB Connection
    public static function setUpConnection()
    {

        if (!isset(Database::$connection)) {
            Database::$connection = new mysqli("localhost", "root", "h2so4MySQL2005", "Eshop", "3306");
        }

    }
    //INSERT , UPDATE ,DELETE
    public static function  iud($sq){
           Database::setUpConnection();
           Database::$connection->query($sq);

    }

    //SELECT
    public static function search($sq){
        Database::setUpConnection();
        $resultset = Database::$connection->query($sq);
        return $resultset;
    }




}
