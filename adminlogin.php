<?php
session_start();

// Check if the user is already logged in, redirect to dashboard if true
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: adminpage.php");
    exit;
}

// Define the correct username and password
$correct_username = "admin";
$correct_password = "helloadmin";

// Define variables to store user input and error messages
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter username.";
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        if($username === $correct_username && $password === $correct_password){
            // Password is correct, start a new session
            session_start();
                            
            // Store data in session variables
            $_SESSION["loggedin"] = true;
            $_SESSION["username"] = $username;                            
                            
            header("location: adminpage.php");
        } else{
            // Password is not valid
            $login_err = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="register.css">
    <style>
        body{ font: 14px sans-serif;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #0066cc, #00cc99);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0; }
        .wrapper{ width: 350px; padding: 20px; 
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
                }

    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Login</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group <?php echo (!empty($username_err)) ? 'has-error' : ''; ?>">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                <span class="help-block"><?php echo $username_err; ?></span>
            </div>    
            <div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
                <span class="help-block"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Login">
            </div>
            <div class="form-group">
                <span class="help-block"><?php echo $login_err; ?></span>
            </div>
        </form>
    </div>    
</body>
</html>
