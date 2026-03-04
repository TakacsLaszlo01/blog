<?php
$hostname = "localhost";
$database = "blog";
$username = "root";
$password = "";
$conn = new PDO("mysql:host=$hostname;dbname=$database",
     $username, $password);

