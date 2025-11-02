<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "si_smp_angkasa_eltari";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
	die("Koneksi Gagal:" . mysqli_connect_error());
}
