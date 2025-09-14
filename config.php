<?php
// Database config - update with your credentials
$mysqli = new mysqli('127.0.0.1', 'root', '', 'wsmsdb' );
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'wsmsdb';

$conn = new mysqli($db_host, $db_user, $db_pass ,$db_name );
if ($conn->connect_error) {
    die('DB connect error: '.$conn->connect_error);
}
$conn->select_db($db_name) or die('Cannot select DB: '.$conn->error);
$conn->set_charset('utf8mb4');
