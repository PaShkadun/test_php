<?php
    $connection;

    function getDatabase() {
        global $connection;

        if (isset($connection))
            return $connection;

        connectDatabase();

        return $connection;
    }

    function connectDatabase() {
        $databaseServer = "localhost";
        $databaseUsername = "root";
        $databasePassword = "";
        $databaseTable = "Test";
        
        global $connection;

        $connection = new mysqli($databaseServer, $databaseUsername, $databasePassword, $databaseTable);
        
        if ($connection->connect_error) {
            die("Connection failed: " . $connection->connect_error);
        }
    }
?>