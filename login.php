<?php
session_start();

include('dbcon.php');

if (isset($_POST['login'])) {
    $staffemail = $_POST['email'];
    $staffpassword = $_POST['password'];

    $selectemailandpassword = "SELECT * FROM users WHERE email='$staffemail' AND pass_hash='$staffpassword'";
    $query = mysqli_query($conn, $selectemailandpassword);
    $rowcount = mysqli_num_rows($query);

    if ($rowcount > 0) {
        $array = mysqli_fetch_array($query);

        $staffID = $array['user_id'];
        $staffname = $array['username'];
        $staffemail = $array['pass_hash'];
        $staffposition = $array['email'];

        $_SESSION['SID'] = $staffID;
        $_SESSION['Sname'] = $staffname;
        $_SESSION['Semail'] = $staffemail;
        $_SESSION['Sposition'] = $staffposition;

        echo "<script>window.alert('Staff Login Successfully!')</script>";
        echo "<script>window.location='usersMenu.php'</script>";

    } else {
        echo "<script>window.alert('Staff Login Failed')</script>";
        echo "<script>window.location='stafflogin.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>Login Form</title>
</head>
<body>
    
<div class="container p-5 mt-5" style="max-width: 800px;" >
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card logform">
                <div class="card-header text-center fs-4">
                    Login Here 
                </div>
                <div class="card-body formemail">
                    <form method="post">
                        <div class="form-group mb-3">
                            <input type="text" class="form-control" id="Email" name="email" placeholder="Enter Your Email" required>
                        </div>
                        <div class="form-group mb-3">
                            <input type="password" class="form-control" placeholder="Enter Your Password" id="Password" name="password" required>
                        </div>
                        <button style="width: 100px;" class="btn lgbtn mb-3" name="login">Login</button>
                        <br><a href="usersRegister.php" >I am a New User</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>

</body>
</html>
