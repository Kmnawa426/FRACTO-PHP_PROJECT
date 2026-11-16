<?php
include '../../config.php';
$admin=new Admin();
session_destroy();
echo "<script>
    window.location.href='../login.php'
    </script>";
?>