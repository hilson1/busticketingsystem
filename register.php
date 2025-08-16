<?php
require 'connection.php';


if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    if($password !== $cpassword)
    {
        echo('<script>alert("Password mismatch")</script>');
    }

    else
    {
        $sql = "INSERT INTO user VALUES (null, '$name', '$email', '$mobile', '$username', '$password')";

        if($conn->query($sql))
        {
            echo('<script>alert("Registration Successful")</script>');
        }
        else
        {
            die('Error: '. $conn->error);
        }
    }    
}

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    if($password !== $cpassword)
    {
        echo('<script>alert("Password mismatch")</script>');
    }

    else
    {
        $sql = "UPDATE user SET name='$name', email='$email', mobile='$mobile', password='$password', type='$type', status=$status WHERE id = $_GET[uid]";

        if($conn->query($sql))
        {
            echo('<script>alert("Update Successful")</script>');
        }
        else
        {
            die('Error: '. $conn->error);
        }
    }    
}

$user = ['name'=>'', 'email'=>'', 'mobile'=>'', 'username'=>'', 'password'=>'', 'type'=>'', 'status'=>false];

if(isset($_GET['uid']))
{
    $sql_single = "SELECT * FROM user WHERE id=$_GET[uid]";
    $single_user = $conn->query($sql_single);
    $user = $single_user->fetch_assoc();
}

if(isset($_GET['did']))
{
    $sql_delete = "DELETE FROM user WHERE id=$_GET[did]";

    if($conn->query($sql_delete))
    {
        echo('<script>alert("User Deleted")</script>');
    }
    else
    {
        die('Error: '. $conn->error);
    }
}

$sql_user = "SELECT * FROM user";
$data = $conn->query($sql_user);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="register.css">
</head>
<body>
    <div class="container">
         <?php
        require 'back.php';
        ?> 
        <h2>Register</h2>
        <div class="row">
            <div class="col-6 offset-3">
                <form action="" method="post">
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name"  class="form-control" value="<?php if(isset($_GET['uid'])) echo $user['name'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $user['email'] ?>">
                </div>

                <div class="mb-3">
                    <label>Mobile</label>
                    <input type="number" name="mobile" class="form-control"
                    min="9700000000" max="9999999999" value="<?php echo $user['mobile'] ?>">
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $user['username'] ?>">
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="<?php echo $user['password'] ?>">
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="cpassword" class="form-control" value="<?php echo $user['password'] ?>">
                </div>

                <div class="mb-3">
                    <input type="submit" name="register" value="Register" class="btn">
                </div>
                <center><a href="login.php">Login</a></center>
        </div>
                </form>
            </div>
        </div>
        

    </div>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>  
</body>
</html>