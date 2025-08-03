<?php
//Manages the PDO (PHP Data Objects) database connection

class Database //class to manage the database connection
{
    private static $conn; //static varible. It stores the PDO object

    public static function connect() { //used to access database connection
        if (!self::$conn) { //to check if the connection has already been connected
            self::$conn = new PDO("mysql:host=localhost;dbname=dbimplementation", "root",""); //creates a new PDO object which connects to MySQL database
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Sets an attribute on the PDO object to throw exceptions when errors occur
        } 
        return self::$conn; //return the PDO connection object so it can be used elsewhere
    }
}
