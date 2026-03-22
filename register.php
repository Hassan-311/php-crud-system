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
    if(isset($_POST['sub'])){
        $Fname = $_POST['first_name'];
        $Lname = $_POST['last_name'];
        $Email = $_POST['email'];
        $Password = $_POST['password'];
        $pnumber = $_POST['phone_number'];

      $image = $_FILES['stu_img']['name'];
      $temp = $_FILES['stu_img']['tmp_name'];
      $location = "images/";
      $saveimages = $location .$image;

      //multiple img

      $totalfiles = count($_FILES['fileimg']['name']);
      $filesarray = array();

      for($i = 0; $i < $totalfiles; $i++){
        $imgname = $_FILES['fileimg']['name'][$i];
        $tmpname = $_FILES['fileimg']['tmp_name'][$i];

        $imageextension = explode('.', $imgname);
        $imageextension = strtolower(end($imageextension));

        $newimagename = uniqid() . '.' . $imageextension;
        move_uploaded_file($tmpname, 'images/' . $newimagename);
        $filesarray[] = $newimagename;

      }

      $filesarray = json_encode($filesarray);


      if(move_uploaded_file($temp,$saveimages)){

        $query = "INSERT INTO `register`(`fname`, `lname`, `email`, `password`,`img`, `phone`,`cnic_img`) VALUES ('$Fname','$Lname','$Email','$Password','$saveimages','$pnumber',$filesarray)";

        $result = mysqli_query($con ,$query);

        if($result){
          header('location: index.php');
        }
        else{
          header('location: server.php');
        }
      }
    }

    if(isset($_POST['reg_up'])){
      $update_id = $_POST['edit_id']; 
      $Fname = $_POST['first_name'];
      $Lname = $_POST['last_name'];
      $Email = $_POST['email'];
      $Password = $_POST['password'];
      $pnumber = $_POST['phone_number'];

      //image uploading
      $image = $_FILES['stu_img']['name'];
      $temp = $_FILES['stu_img']['tmp_name'];
      $location = "images/";
      $saveimages = $location.$image;

      $totalfiles = count($_FILES['fileimg']['name']);
      $filesarray = array();

      for($i = 0; $i < $totalfiles; $i++){
        $imgname = $_FILES['fileimg']['name'][$i];
        $tmpname = $_FILES['fileimg']['tmp_name'][$i];

        $imageextension = explode('.', $imgname);
        $imageextension = strtolower(end($imageextension));

        $newimagename = uniqid() . '.' . $imageextension;
        move_uploaded_file($tmpname, 'images/' . $newimagename);
        $filesarray[] = $newimagename;

      }

      $filesarray = json_encode($filesarray);

      if(move_uploaded_file($temp,$saveimages)){
        $up_query = "UPDATE `register` SET `fname`='$Fname',`lname`='$Lname',`email`='$Email',`password`='$Password',`img`='$saveimages', `phone`='$pnumber',`cnic_img`='$filesarray' WHERE id='$update_id'";

        $update_query_run = mysqli_query($con , $up_query);

        if($update_query_run){
          header("location: index.php");
        }else{
          header("location: index.php");
        }

      }
    };

    if(isset($_POST['register_delete_btn'])){
      $Did = $_POST['delete_id'];
      $delete_query = "DELETE FROM `register` WHERE id='$Did' ";
      $delete_query_run = mysqli_query($con , $delete_query);

      if($delete_query_run){
        header("location: index.php");
      }else{
        header("location: index.php");
      }
    }

    
    ?>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-10 mt-3">
                    <div class="card">
                        <div class="card-header">
                            <h4>Register</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                 <label>First Name</label>
                                 <input type="text" class="form-control" name="first_name"placeholder="Enter First Name" required>
                               </div>
                               <div class="mb-3">
                                 <label>Last Name</label>
                                 <input type="text" class="form-control" name="last_name"placeholder="Enter Last Name" required>
                               </div>
                               <div class="mb-3">
                                 <label>Email</label>
                                 <input type="email" class="form-control" name="email"placeholder="Enter Email Address" required> 
                               </div>
                               <div class="mb-3">
                                 <label>Password</label>
                                 <input type="password" class="form-control" name="password"placeholder="Enter Password" required>
                               </div>
                               <div class="mb-3">
                                 <label>Image</label>
                                 <input type="file" class="form-control" name="stu_img"placeholder="Image" required>
                               </div>
                               <div class="mb-3">
                                 <label>Phone Number</label>
                                 <input type="number" class="form-control" name="phone_number"placeholder="Enter Phone Number" required>
                               </div>
                               <div class="mb-3">
                                 <label>CNIC</label>
                                 <input type="file" class="form-control" name="fileimg[]" accept=".jpg, .jpeg, .png" placeholder="cnic" required multiple>
                               </div>
                            <a href="index.php" class="btn btn-danger">Cancel</a>
                               <button type="submit" class="btn btn-primary" name="sub">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
