<?php
// Database credentials are read from environment variables.
// Never commit real credentials to the repository.
$db_name = getenv('DB_NAME') ?: 'bin';
$user_name = getenv('DB_USER') ?: 'root';
$user_pass = getenv('DB_PASS') ?: '';
$db_host = getenv('DB_HOST') ?: 'localhost';

$conn = mysqli_connect($db_host, $user_name, $user_pass, $db_name);

if (!$conn) {
    die(mysqli_connect_error());
}
