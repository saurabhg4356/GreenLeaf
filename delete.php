<?php
include "db.php";
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $result = $conn->prepare("delete from plants where id = ?");
    $result->bind_param("i",$id);
    if($result->execute()){
        header("Location:dashboard.php");
    }
}

?>