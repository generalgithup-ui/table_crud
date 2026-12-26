<?php session_start() ?>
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

    @media (max-width: 576px) {

      /* កែទទឹង Container ឱ្យសមនឹង Phone */
      .main-container {
        width: 100% !important;
        height: auto !important;
        padding: 0 12px;
      }

      /* បន្ថយទំហំអក្សរ Heading */
      h1 {
        font-size: 22px;
      }

      /* បន្ថយទំហំ Button */
      .btn {
        font-size: 12px;
        padding: 6px 10px;
      }

      /* បន្ថយទំហំអក្សរ Table */
      .table th,
      .table td {
        font-size: 12px;
        padding: 8px;
        white-space: nowrap;
      }

    }
    /* for ipad */
    @media (min-width: 577px) and (max-width: 991px) {

      .main-container {
        width: 95% !important;
        height: auto !important;
      }

      h1 {
        font-size: 28px;
      }

    }

    /* ============================= */
    /* Responsive for Computer */
    /* ============================= */
    @media (min-width: 992px) {

      .main-container {
        width: 800px;
      }

    }
  </style>
</head>

<body>
  <div class="d-flex justify-content-center align-items-center">
    <div class="main-container" style="width: 800px; height: 400px;">
      <div class="w-100 d-flex justify-content-between mt-5">
        <h1 class="fst-normal text-primary fw-bold">Add student</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
          Add student
        </button>
      </div>
      <div>
        <div class="table-responsive">
          <table class="table table-bordered mt-3 text-center">
            <tr class="table-warning">
              <th>Id</th>
              <th>Name</th>
              <th>Gender</th>
              <th>Email</th>
              <th>Number_phone</th>
              <th>Password</th>
              <th>Action</th>

            </tr>
            <?php
            include "database.php";
            $select = "SELECT id,name,gender,email,number_phone,password FROM student ";
            $checks = mysqli_query($Check, $select);
            while ($result = mysqli_fetch_assoc($checks)) {
            ?>
              <tr>
                <td><?= $result['id'] ?></td>
                <td><?= $result['name'] ?></td>
                <td><?= $result['gender'] ?></td>
                <td><?= $result['email'] ?></td>
                <td><?= $result['number_phone'] ?></td>
                <td><?= $result['password'] ?></td>
                <td class="d-flex justify-content-center gap-2">
                  <form action="update.php" method="POST">
                    <button name="update" value="<?= $result['id'] ?>" class="btn btn-info">Update</button>
                  </form>
                  <form action="delete.php" method="POST">
                    <button name="delete" value="<?= $result['id'] ?>" class="btn btn-danger">Delete</button>
                  </form>
                </td>
              </tr>

            <?php
            }
            ?>
          </table>
        </div>
        <?php
        if (isset($_SESSION['message'])) {
          //echo $_SESSION['message'];
        ?>
          <script>
            Swal.fire({
              title: "Succesfully.",
              text: "<?= $_SESSION['message'] ?>",
              icon: "question"
            });
          </script>
        <?php
        }
        ?>
      </div>

    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="insert.php" method="POST">
          <div class="modal-body mt-1">
            <label for="">Username</label>
            <input type="text" name="name" class="form-control mt-1" placeholder="enter name">
            <label for="">Gender</label>
            <input type="text" name="gender" class="form-control mt-1" placeholder="enter gernder">
            <label for="">Email</label>
            <input type="text" name="email" class="form-control mt-1" placeholder="enter email">
            <label for="">Number phone</label>
            <input type="text" name="number_phone" class="form-control mt-1" placeholder="enter num_ph">
            <label for="">Password</label>
            <input type="text" name="password" class="form-control mt-1" placeholder="enter password">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Don`t save</button>
            <button type="submit" name="btn_submit" class="btn btn-primary">Save </button>
          </div>
        </form>

      </div>
    </div>
  </div>

</body>

</html>