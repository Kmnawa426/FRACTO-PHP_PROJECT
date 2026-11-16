<?php
include "../../config.php";
$admin=new Admin();

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $stmt=$admin->ret("SELECT * FROM `admin` WHERE `a_email`='$email'");
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    if($row['a_pass']==$password){
        $_SESSION['a_id']=$row['a_id'];
        echo "
        <script>
        alert(`Login Successful`);
        window.location.href=`../index.php`;
        </script>
        ";
    }else{
        echo "
        <script>
        alert(`Invalid Email or Password`);
        window.location.href=`../login.php`;
        </script>
        ";
    }
}

?>


