<?php
include "../config.php";
$admin=new Admin();

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $stmt=$admin->ret("SELECT * FROM `investor` WHERE `i_email`='$email'");
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    $checkpass=password_verify($password,$row['i_pass']??0);
    if($checkpass){
        $_SESSION['i_id']=$row['i_id'];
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

if(isset($_POST['register'])){
    $name=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $address=$_POST['address'];
    $phone=$_POST['phone'];
    $hashedPass=password_hash($password,PASSWORD_DEFAULT);
    $stmt=$admin->ret("SELECT * FROM investor where i_email='$email'");
    $no=$stmt->fetch(PDO::FETCH_ASSOC);
    if($no>0){
        
        echo "
        <script>
        alert(`Invalid Email or Password`);
        window.location.href=`../login.php`;
        </script>
        ";
    }else{
        $newst=$admin->cud("INSERT INTO `investor`(`i_name`, `i_email`, `i_pass`, `i_address`, `i_phone`) VALUES ('$name','$email','$hashedPass','$address','$phone')","");
        if($newst){        
        echo "
        <script>
        alert(`Registration Succesfull`);
        window.location.href=`../index.php`;
        </script>
        ";
    }
    }
}

?>


