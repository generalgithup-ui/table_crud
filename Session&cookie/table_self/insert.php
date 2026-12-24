<?php
include "database.php";
session_start();
if(isset($_POST['btn_submit'])){
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $num_ph = $_POST['number_phone'];
    $password = $_POST['password'];
    $insert = "INSERT INTO student (name,gender,email,number_phone,password) VALUES ('$name','$gender','$email','$num_ph','$password')";
    try{
        $interted = mysqli_query($Check,$insert);
        $_SESSION['message']= "Inserted succesfully";
        header("Location:view.php");
        exit();
    }catch(mysqli_sql_exception $r){
        echo $r->getMessage();
    }

}
?>