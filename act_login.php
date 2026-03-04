<?php
session_start();
include "koneksi.php";

$user = $_POST['username'];
$psw = md5($_POST['psw']);
$level = $_POST['level'];
$op = $_GET['op'];

if ($op == "in") {
    $query_l = "SELECT * FROM register WHERE username='$user' AND password='$psw' AND level='$level'";
    $h_l = $koneksi->query($query_l);

    if (mysqli_num_rows($h_l) == 1) {
        $d_l = $h_l->fetch_array();

        $_SESSION['username'] = $d_l['username'];
        $_SESSION['level'] = $d_l['level'];

        $level_lower = strtolower($d_l['level']);
        if (in_array($level_lower, ['warga', 'panitia', 'berqurban'])) {
            $_SESSION['id_peserta'] = $d_l['id_peserta'];
        }

        if (strtolower($d_l['level']) == "admin") {
            header("location:Dasadmin.php");
        } else if (strtolower($d_l['level']) == "panitia") {
            header("location:Daspanitia.php");
        } else if (strtolower($d_l['level']) == "warga") {
            header("location:Daswarga.php");
        } else if (strtolower($d_l['level']) == "berqurban") {
            header("location:Dasberqurban.php");
        } else {
            die("Level tidak dikenali. <a href=\"javascript:history.back()\">Kembali</a>");
        }
        exit;
    } else {
        echo "Username / Password / Level salah! <a href='javascript:history.back()'>Kembali</a>";
    }
} elseif ($op == "out") {
    unset($_SESSION['username']);
    unset($_SESSION['level']);
    unset($_SESSION['id_peserta']); 
    header("location:formlogin.html");
}
?>