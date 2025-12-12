<?php
/*
File: config.php
Tujuan: Konfigurasi dan koneksi database
*/

// Pengaturan Database
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'dbcv');

// Membuat koneksi ke database
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Membuat database jika belum ada
$sql_create_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (!$conn->query($sql_create_db)) {
    die("Error saat membuat database: " . $conn->error);
}

// Memilih database
$conn->select_db(DB_NAME);

// Membuat tabel 'users' jika belum ada
$sql_create_users = "
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($sql_create_users)) {
    die("Error saat membuat tabel users: " . $conn->error);
}

// Membuat tabel 'artikel' jika belum ada
$sql_create_artikel = "
CREATE TABLE IF NOT EXISTS `artikel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `tgl_dibuat` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($sql_create_artikel)) {
    die("Error saat membuat tabel artikel: " . $conn->error);
}

// Cek dan tambahkan kolom 'gambar' jika belum ada di tabel 'artikel'
$check_column_sql = "SHOW COLUMNS FROM `artikel` LIKE 'gambar'";
$result = $conn->query($check_column_sql);
if ($result->num_rows == 0) {
    $alter_table_sql = "ALTER TABLE `artikel` ADD `gambar` VARCHAR(255) NULL DEFAULT NULL AFTER `isi`";
    if (!$conn->query($alter_table_sql)) {
        die("Error saat menambahkan kolom gambar: " . $conn->error);
    }
}

// Cek apakah user admin sudah ada, jika tidak, buat satu
$admin_user = 'admin';
$admin_pass = 'admin123'; // Password default, sangat disarankan untuk diganti

// Hash password
$hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);

// Query untuk cek admin
$check_admin = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check_admin->bind_param("s", $admin_user);
$check_admin->execute();
$result = $check_admin->get_result();

if ($result->num_rows == 0) {
    // Jika admin belum ada, insert
    $insert_admin = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $insert_admin->bind_param("ss", $admin_user, $hashed_password);
    $insert_admin->execute();
}

// Membuat tabel 'komentar' jika belum ada
$sql_create_komentar = "
CREATE TABLE IF NOT EXISTS `komentar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_artikel` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `komentar` text NOT NULL,
  `tgl_dibuat` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_artikel` (`id_artikel`),
  CONSTRAINT `komentar_ibfk_1` FOREIGN KEY (`id_artikel`) REFERENCES `artikel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($sql_create_komentar)) {
    die("Error saat membuat tabel komentar: " . $conn->error);
}

// Set session start jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}