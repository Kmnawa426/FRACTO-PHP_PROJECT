<?php
include '../config.php';
$admin = new Admin();
session_destroy();
echo "<script>
alert('Logout Successfull');
    window.location.href='../index.php';
    </script>";
?>