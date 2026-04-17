<?php
$conn = new mysqli("localhost", "root", "", "db_cajupure");

if ($conn->connect_error) {
    die("Koneksi gagal");
}
