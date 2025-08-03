<?php
//Manages the PDO (PHP Data Objects) database connection

class Database //class to manage the database connection
{
    private static $conn; //static varible. It stores the PDO object

    public static function connect() { //used to access database connection
        if (!self::$conn) { //to check if the connection has already been connected
            
        }
    }
}
