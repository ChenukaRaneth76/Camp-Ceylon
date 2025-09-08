<?php
function db_connect() {
    $host = 'localhost';
    $user = 'root'; 
    $pass = '';
    $db   = 'camp_ceylon';

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    return $conn;
} 