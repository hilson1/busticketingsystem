 <?php
require 'connection.php';
session_start();

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";

    $data = $conn->query($sql);

    if($data->num_rows > 0)
    {
        $user=$data->fetch_assoc();
        // print_r($data);
        // print_r($data->fetch_assoc());
        $_SESSION['id'] = $user['id'];
        $_SESSION['un'] = $user['username'];
        $_SESSION['type'] = $user['type'];
        header('location: dashboard.php');
    }
    else
    {
        echo('<script>alert("Wrong Credentials")</script>');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Ticket Booking Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="register.css">
</head>

<body>
    <div class="container">
        <?php
        require 'back.php';
        ?>
        <h2>Login</h2>
        <form action="" method="post">
            <div class="mb-3">
                <label for="loginUsername" class="form-label">Username</label>
                <input type="text" class="form-control" id="loginUsername" name="username" required>
            </div>
            <div class="mb-3">
                <label for="loginPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="loginPassword" name="password" required>
            </div>
            <button type="submit" class="btn" name="login">Login</button>
        </form>
        <div class="text-center mt-3">
            <a href="register.php">Register</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>