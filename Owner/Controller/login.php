<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $admin->ret("SELECT * FROM `owner` WHERE `o_email`='$email'");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $checkpass = password_verify($password, $row['o_pass']??0);
    $checkstatus=$row['o_status']??0=='approved';
    if ($checkpass) {
        if (!$checkstatus) {
            echo "
        <script>
        alert(`You are not Approved to Login`);
        window.location.href=`../login.php`;
        </script>
        ";
        }
        $_SESSION['o_id'] = $row['o_id'];
        echo "
        <script>
        alert(`Login Successful`);
        window.location.href=`../index.php`;
        </script>
        ";
    } else {

        echo "
        <script>
        alert(`Invalid Email or Password`);
        window.location.href=`../login.php`;
        </script>
        ";
    }
}


if (isset($_POST['register'])) {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $hashedPass = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $admin->ret("SELECT * FROM owner where o_email='$email'");
    $no = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($no > 0) {
        echo "
        <script>
        alert(`Invalid Email or Password`);
        window.location.href=`../login.php`;
        </script>
        ";
    } else {
        $newst = $admin->cud("INSERT INTO `owner`(`o_name`, `o_email`, `o_pass`, `o_address`, `o_phone`) VALUES ('$name','$email','$hashedPass','$address','$phone')", "");
        if ($newst) {
            echo "
        <script>
        alert(`Registration Succesfull`);
        window.location.href=`../index.php`;
        </script>
        ";
        }
    }
}
