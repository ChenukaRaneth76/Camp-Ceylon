<?php
session_start();
require_once 'libs/jwt_middleware.php';

// Clear JWT tokens
jwtLogout();

// Redirect to home page
header('Location: Home.php');
exit();
?>