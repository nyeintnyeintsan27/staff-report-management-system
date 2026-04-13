<?php 
include ('dbcon.php');

function CancelOrder(){
    global $connect;
    $ORID=$_GET['id'];
    $db_OrderQty=0;
    $db_PdQty=0;
    $id=0;
    $SelectOrderQty=mysqli_query(mysql:$connect,query: "SELECT ProductID,Qty from orderdetail where OrderID='$ORID'");
    while ($out=mysqli_fetch_array($SelectOrderQty))
    {
        $db_OrderQty=$out['Qty'];
        $id=$out['ProductID'];

        $SelectPdQty=mysqli_query(mysql:$connect,query: "SELECT StockNumber from product where ProductID='$id'");
        while ($out=mysqli_fetch_array($SelectPdQty))
        {
            $db_PdQty=$out['StockNumber'];

        }
        $query="UPDATE product SET StockNumber ='".($db_PdQty+$db_OrderQty)."' WHERE ProductID='".$id."';";
        mysqli_query($connect,$query);
    }
    $delOrderDetail="DELETE FROM orderdetail WHERE OrderID=$ORID";
    if (mysqli_query($connect,$delOrderDetail))
    {
        echo "<script>window.alert('Order Detail is successfully Deleted.')</script>";
    }
    else {
        echo "<script>window.alert('Failed to delete order detail.')</script>";
    }
    $delOrder="DELETE FROM orders WHERE OrderID='$ORID'";
    if (mysqli_query($connect,$delOrder))
    {
        echo "<script>window.alert('Order is successfully Deleted')</script>";
    }
    else{
        echo "<script>window.alert('Failed to delete order.')</script>";
    }
}

function Select($sqlStatement = "") {
    global $conn;
    $result = $conn->query($sqlStatement);
    // Check for errors
    if (!$result) {
        die("Error executing query: " . $conn->error);
    }
    // Fetch all results into an associative array
    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    // Close the database connection
    return $data;
}

function NewUser()
{
    global $conn;
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $profileimg = $_FILES['profileimg'];

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Upload Profile Image
    $targetDir = "images/"; // Directory to save images
    $targetFile = $targetDir . basename($profileimg['name']);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    // Handle profile image upload
    
    if (!in_array($imageFileType, $allowedTypes)) {
        return "Only JPG, JPEG, PNG, and GIF files are allowed.";
    }
    $query="SELECT * FROM users WHERE email='".$email."'";
    $data=Select($query);
    if(sizeof($data)>0)
    {
        echo "<script>alert('Invalid User, Email Already Registered!')</script>";
    }
    else
    {
        // Insert data into the database
        $sql = "INSERT INTO users(username, pass_hash, email, profileimg)";
        $sql .="VALUES ('$username', '$hashedPassword', '$email')";

        if ($conn->query($sql) === TRUE) // mysqli_query("SQl Statement")
        {
            echo "<script>alert('User data inserted successfully!');</script>";
            // Upload file to the server
            if (moveUploadedFile($_FILES["ProfileImage"]["tmp_name"], $targetFile)) 
            { 
                echo "<script>alert('User Profile Uploaded!');</script>";
            } 
            else 
            {
                echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
            }
        } 
        else 
        {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

function userLogin()
{
    global $conn;
 
    $mail= $_POST['Email'];
    $password= $_POST['Password'];
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $query= "select * from users where email='$mail'";
    $go_query=mysqli_query($conn,$query);

    $go_query=mysqli_query($conn,$query);
    while($out = $go_query->fetch_assoc()) //loop array and assign variable
    {
        $db_userID=$out['user_id'];
        $db_user_name=$out['username'];
        $db_user_mail=$out['email'];
        $db_password=$out['pass_hash'];
    
        if($db_user_mail==$mail && $db_password==$hashedPassword)
        {
            session_start();
            $_SESSION['admin']=$db_user_name;
            $_SESSION['UserID']=$db_userID;
             $_SESSION['UserName']=$db_user_name;
            header('location:index.php');
        }
        else
        {
            echo "<script>alert('Invalid User Name Or Password!')</script>";
        }              
    }
}
?>