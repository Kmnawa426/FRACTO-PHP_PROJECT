<?php
include "../../config.php";
$admin=new Admin();

if(isset($_GET['deleteinvestor'])){
    $i_id=$_GET['deleteinvestor'];

    $stmt=$admin->cud("DELETE FROM `investor` WHERE `i_id`='$i_id'","");

    if($stmt){
        echo "
        <script>
        alert(`Investor Deleted Successfully`);
        window.location.href=`../investors.php`;
        </script>
        ";
    }else{
        echo "
        <script>
        alert(`Investor Didnt Deleted`);
        </script>";
    }
}
?>