<?php
include('../config.php');
$admin=new Admin();

$semail=$_SESSION['supemail'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];

if($password==$cpassword)
{
	$password=password_hash($password,PASSWORD_DEFAULT);
	  $sql=$admin->cud("UPDATE `investor` SET `i_pass`='$password' where `i_email`='$semail'","saved");
	  echo "<script>alert('password is sucessfully changed');
    window.location='../login.php';
 </script>"; 

}
else
{
	 echo "<script>alert('Password didn't match');
    window.location='../createpassword.php';
 </script>";
}