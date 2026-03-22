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

    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-12 mt-5">
                    <div class="card">
                        <div class="card-header">
                            <h4>PHP CRUD
                                <a href="register.php" class="btn btn-primary float-end">Add / Register</a>
                            </h4>
                            

                        </div>
                        <div class="card-body">
                            <?php
                            include("server.php");
                            $register = "SELECT * FROM `register`";
                            $register_run = mysqli_query($con , $register);

                            // if(mysqli_num_row($register_run) > 0){

                            // };  
                                                     
                            ?>
                            <table class="table table-bordered">
                             <thead>
                                 <tr>
                                     <th scope="col">ID</th>
                                     <th scope="col">First</th>
                                     <th scope="col">Last</th>
                                     <th scope="col">Email</th>
                                     <th scope="col">Password</th>
                                     <th scope="col">image</th>
                                     <th scope="col">Phone</th>
                                     <th scope="col">CNIC</th>
                                 </tr>
                             </thead>
                             <tbody>
                                <?php while($reg_row = mysqli_fetch_array($register_run)){ 
                                    ?>

                               
                                    <tr>
                                     <!-- fetch from database  -->
                                     <th scope="row"><?php echo $reg_row['id'];?></th>
                                     <td><?php echo $reg_row['fname'];?></td>
                                     <td><?php echo $reg_row['lname'];?></td>
                                     <td><?php echo $reg_row['email'];?></td>
                                     <td><?php echo $reg_row['password'];?></td>
                                     <td><img src="images/<?php echo $reg_row['img'];?>" height=50px alt=""></td>
                                     <td><?php echo $reg_row['phone'];?></td>
                                     <td><img src="images/<?php echo $reg_row['cnic_img'];?>" height=50px alt=""></td>
                                     <td>
                                        <a href="register-edit.php?id=<?php echo $reg_row['id'];?>" class="btn btn-info">EDIT</a>
                                     </td>
                                     <td>
                                        <form action="register.php"method="POST">
                                             <input type="hidden" class="form-control" name="delete_id" value="<?php echo $reg_row['id'];?>">
                                             <button type="submit" class="btn btn-danger" name="register_delete_btn">Delete</button>

                                        </form>
                                     </td>
                                    </tr>
                                 <?php };?>
                             </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>



        
        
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
