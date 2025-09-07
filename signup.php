<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Name = $_POST['Name'];
    $ID = $_POST['ID'];
    $Email = $_POST['Email'];
    $Password = $_POST['Password'];
    $conn= new mysqli('localhost', 'root', '', "start_coding");
    if ($conn) {
        $sql = $conn->prepare("insert into info(ID,Email,Password,Name)values('$ID','$Email','$Password','$Name')");
        $sql->execute();
        $sql->close();
        $conn->close();
        header("Location:signup&login.php");
        die;
    }
}
?>