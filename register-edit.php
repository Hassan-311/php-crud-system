<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <?php
    include("server.php");
    $id = $_GET['id'];
    $reg_query = "SELECT * FROM `register` WHERE id='$id' ";
    $query_run = mysqli_query($con , $reg_query);

    while($fetch = mysqli_fetch_array($query_run)){
    ?>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-10 mt-3">
                    <div class="card">
                        <div class="card-header">
                            <h4>Register - edit</h4>
                        </div>
                        <div class="card-body">
                            <form action="register.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" class="form-control" name="edit_id" value="<?php echo $fetch['id']; ?>">

                                <div class="mb-3">
                                 <label>First Name</label>
                                 <input type="text" class="form-control" name="first_name" value="<?php echo $fetch['fname']; ?>">
                               </div>
                               <div class="mb-3">
                                 <label>Last Name</label>
                                 <input type="text" class="form-control" name="last_name" value="<?php echo $fetch['lname']; ?>">
                               </div>
                               <div class="mb-3">
                                 <label>Email</label>
                                 <input type="email" class="form-control" name="email" value="<?php echo $fetch['email']; ?>">
                               </div>
                               <div class="mb-3">
                                 <label>Password</label>
                                 <input type="password" class="form-control" name="password" value="<?php echo $fetch['password']; ?>">
                               </div>
                               <div class="mb-3">
                                 <label>Image</label>
                                 <input type="file" class="form-control" name="stu_img" value="<?php echo $fetch['img']; ?>">
                               </div>

                               <div class="mb-3">
                                 <label>Phone Number</label>
                                 <input type="number" class="form-control" name="phone_number" value="<?php echo $fetch['phone']; ?>">
                               </div>
                               <div class="mb-3">
                                 <label>CNIC</label>
                                 <input type="file" class="form-control" name="fileimg[]" accept=".jpg, .jpeg, .png" value="<?php echo $fetch['cnic_img']; ?>" required multiple>
                               </div>
                            <a href="index.php" class="btn btn-danger">Cancel</a>
                               <button type="submit" class="btn btn-primary" name="reg_up">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php };?>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
