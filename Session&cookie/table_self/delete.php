<?php
include "database.php";
session_start();
if(isset($_POST['delete'])){
    $delete_id = $_POST['delete'];
    $del = "DELETE FROM student WHERE id =$delete_id";
    try{
        $deletes = mysqli_query($Check,$del);
        $_SESSION['message'] = "Deleted succesfully";
        header('Location: view.php');
        exit();
    }catch(mysqli_sql_exception $f){
        echo $f->getMessage();
    }
}



?>