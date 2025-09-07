<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ID = $_POST['ID'];
    $password = $_POST['Password'];
    $conn= new mysqli('localhost', 'root', '', "start_coding");
    if ($conn) {
        $query = "select * from info where ID='$ID' limit 1 ";
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            if ($data['Password'] === $password) {
                session_start();
        $_SESSION['Name']=$data['Name'];
        $_SESSION['ID']=$ID;

                header("Location:datshbord.php");
                die;
            }
            echo ("wrong password !!");
        } else {
            echo ("no account found , please sign up!!");}
    }
}
?>