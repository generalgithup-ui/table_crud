<?php
include "database.php";
session_start();
if(isset($_POST['update'])){
    $update_id = $_POST['update'];
    echo $update_id;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
     .form-control {
         padding: 10px;
         border-radius: 8px;
         font-size: 14px;
         border: 1px solid gray;

     }
      .form-control:focus {
         border-color: #86b7fe;
         box-shadow: 0 0 0 0.1rem blue;
    }
    </style>
</head>
<body>
    <?php
    $select = "SELECT id,name,gender,email,number_phone,password FROM student WHERE id= $update_id";
    $check = mysqli_query($Check ,$select);
    $result = mysqli_fetch_assoc($check);
    ?>
<div class="d-flex justify-content-center align-items-center">
        <div style="width: 500px; height: 400px;">
              <form action="update.php" method="POST">
          <div class="modal-body mt-1">
           <label for="">Username</label>
           <input type="text" value="<?= $result['name'] ?>" name="name" class="form-control mt-1" placeholder="enter name" >
           <label for="">Gender</label>
           <input type="text" value="<?= $result['gender']?>" name="gender" class="form-control mt-1" placeholder="enter gernder">
           <label for="">Email</label>
           <input type="text" value="<?= $result['email']?>" name="email" class="form-control mt-1" placeholder="enter email">
           <label for="">Number phone</label>
           <input type="text" value="<?= $result['number_phone']?>" name="number_phone" class="form-control mt-1" placeholder="enter num_ph">
           <label for="">Password</label>
           <input type="text" value="<?= $result['password']?>" name="password" class="form-control mt-1" placeholder="enter password">
         </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Don`t save</button>
               <button type="submit" value="<?= $result['id'] ?>" name="btn_update" class="btn btn-primary">Update </button>
           </div>
      </form>
     
</body>
</html>
                   
       </div>
</div>



<?php
}
?>
<?php

if(isset($_POST['btn_update'])){
    $update_id = $_POST['btn_update'];
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $number_phone = $_POST['number_phone'];
    $password = $_POST['password'];
    $update= "UPDATE student SET
       name='$name',
       gender= '$gender',
       email ='$email',
       number_phone = '$number_phone',
       password = '$password'
       WHERE id = $update_id;
    ";
    try{
        $up = mysqli_query($Check,$update);
        $_SESSION['message']= "Updated succsfully";
        header('Location: view.php');
    }catch(mysqli_sql_exception $r){
        echo $r->getMessage();
    }
}


?>