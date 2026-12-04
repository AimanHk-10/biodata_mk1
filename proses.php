<?php

// Memulakan session
session_start();

// Mengambil data daripada borang index.php
$nama = $_POST['nama'];
$matrik = $_POST['matrik'];
$umur = $_POST['umur'];
$jantina = $_POST['jantina'];
$kursus = $_POST['kursus'];
$semester = $_POST['semester'];
$email = $_POST['email'];

// Menyimpan data dalam SESSION
$_SESSION['nama'] = $nama;
$_SESSION['matrik'] = $matrik;
$_SESSION['umur'] = $umur;
$_SESSION['jantina'] = $jantina;
$_SESSION['kursus'] = $kursus;
$_SESSION['semester'] = $semester;
$_SESSION['email'] = $email;

// Pergi ke fail papar.php
header("Location: papar.php");
exit();

?>