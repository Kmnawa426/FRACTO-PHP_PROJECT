
 <?php
 include "../../config.php";

$i_id = $_SESSION['i_id'];
 $admin=new Admin();
 if(isset($_POST['submit_payment'])){
    $inv_id=$_POST['inv_id'];
    $stmt=$admin->cud("UPDATE investments SET payment='recieved' WHERE i_id='$i_id' AND   inv_id='$inv_id' AND payment='pending'","");
    if($stmt){
        $newst=$admin->cud("UPDATE properties SET `total_shares`-","");
         echo "
        <script>
        alert('Payment Succesfull');
        window.location.href='../pending-investments.php';
        </script>
        ";
    }else{
        echo "
        <script>
        alert('Unable to Make Payment');
        window.location.href='../pending-investments.php';
        </script>
        ";

    }
 }


?>