<?php
include "server1.php";

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
   
    $query = "DELETE FROM product WHERE id = '$id'";
    $del = mysqli_query($db, $query);

    if($del) {
        header("location:products.php"); 
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($db);
    }
}
?>