<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Menu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<?php if(empty( $_SESSION['UserID'])):?>
        <nav class="navbar navbar-expand-lg text-uppercase sticky-top shadow-lg usermenubar">
            <a class="navbar-brand m-1" href="usersMenu.php"><img src="images/Logo.png" alt="" style="width:90px; height: 90px; border-radius: 50%; object-fit: cover;"></a>
            <!-- Toggler/collapsible button for small screens -->
            <button class="navbar-toggler m-1" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse m-1" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php"><h5>Home </h5><span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="uploadexcel.php">Upload</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quantests.php">Check</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quantests.php">Table List</a>
                    </li>
                </ul>
            </div>
            <!-- Login and Signup Buttons -->
            <span class="inline">
                <a href="login.php">
                <button class="btn logbtn m-1" style="width: 100px;">Login</button>
                </a>
                <a href="userRegistor.php" >
                <button class="btn signbtn m-1" style="width: 100px;">Sign Up</button>
                </a>
            </span>
        </nav>
    <?php else:?>
        <nav class="navbar navbar-expand-lg navbar-light bg-light text-uppercase sticky-top shadow-lg" style="color: cyan;">
            <a class="navbar-brand m-1" href="index.php"><img src="#" alt="" style="width:50px; height: 50px;"></a>
            <!-- Toggler/collapsible button for small screens -->
            <button class="navbar-toggler m-1" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse m-1" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php"><h5>Home </h5><span class="sr-only">(current)</span></a>
                    </li>
                </ul>
            </div>
            <!-- Login and Signup Buttons -->
            <span class="inline">
                <a href="logout.php">
                    <button class="btn btn-primary m-1" style="width: 100px;">Logout</button>
                </a>
            </span>
        </nav>
    <?php endif?>
    
</body>
</html>