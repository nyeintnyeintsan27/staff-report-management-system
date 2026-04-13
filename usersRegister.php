
<?php
include('dbcon.php');
if (isset($_POST['btnSave'])) 
{
    $staffname=$_POST['username'];
    $staffemail=$_POST['email'];
    $staffpassword=$_POST['password'];
    
    
    $img1=$_FILES['profileimg']['name'];
	$copyfolderfile="images/";
	$filename1=$copyfolderfile.uniqid()."_".$img1; //uniqid ka photo duplicate ma phyit ag loat//
	$copy=copy($_FILES['profileimg']['tmp_name'],$filename1);

	if (!$copy) 
	{
		echo "<p>Cannot Upload Image1</p>";
		exit();
	}

    //.........Password Format............//

    $number=preg_match('@[0-9]@', $staffpassword);
    $upperletter=preg_match('@[A-Z]@', $staffpassword);
    $lowerletter=preg_match('@[a-z]@', $staffpassword);
    $specialcharacter=preg_match('@[^/w]@', $staffpassword);



    // Email check //

     $staffaccountcheck="SELECT * FROM users WHERE email='$staffemail' AND pass_hash='$staffpassword'";

    $staffquery=mysqli_query($conn,$staffaccountcheck);

    $staffrow=mysqli_num_rows($staffquery);
    if ($staffrow>0) //duplicate phyit ma phyit sit drr//
    {
        echo "<script>window.alert('Your Email Already Exist!')</script>";
        echo "<script>window.location='staffregister.php'</script>";
    }
    else if (strlen($staffpassword)<8 || !$number || !$upperletter || !$lowerletter || !$specialcharacter)//Password sitt drr, (||) OR Gate Use //
    {
        echo "<script>window.alert('Your Password length must include 8 character and include number,upperletter,lowerletter and specialcharacter')</script>";
        echo "<script>window.location='usersRegister.php'</script>";

    }
    else
    {
        $staffinsertdata="INSERT INTO users(username,pass_hash,email,profileimg)
            VALUES('$staffname','$staffpassword','$staffemail','$filename1')";

        $inserted=mysqli_query($conn,$staffinsertdata);
        if ($inserted) 
        {
            echo "<script>window.alert('Your Staff Account is Successfully!')</script>";
            echo "<script>window.location='usersMenu.php'</script>";
        }
    }


}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration Form</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container mt-3" style="max-width: 850px;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card" style=" box-shadow: 1px 1px 3px 5px gray;">
                    <div class="card-header text-center usercard text-white">
                        <h4 class=" rgtitle">User Registration Form</h4>
                    </div>
                    <div class="card-body userbody">
                        <form id="registrationForm" action="usersRegister.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3 rgpic">
                                <img src="images/R.png" id="imagePreview" class="img-preview img-fluid" alt="Image Preview">
                            </div>
                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter Your UserName" required>
                            </div>
                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Your Password" required>
                            </div>
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter Your Email" required>
                            </div>
                            
                            <!-- Profile Image -->
                            <div class="mb-3">
                                <label for="profileimg" class="form-label">Profile Image</label>
                                <input type="file" class="form-control" id="profileimg" name="profileimg" accept="image/*" onchange="previewImage(event)">
                                
                            </div>
                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button name='btnSave' class="btn rgbtn">Register</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JavaScript for Image Preview -->
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>
