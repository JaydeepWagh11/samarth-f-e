<?php
// Database connection settings. Update with your local MySQL credentials.
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = ''; // set your MySQL password
const DB_NAME = 'fabrication_site';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

