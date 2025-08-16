<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['id'])) {
  header("Location: login.php");
  exit();
}

$userId = $_SESSION['id']; // More descriptive name

$sqlUser = "SELECT * FROM user WHERE id='$userId'";
$resultUser = $conn->query($sqlUser);

if ($resultUser && $resultUser->num_rows > 0) {
  $user = $resultUser->fetch_assoc();
} else {
  // Consider a more user-friendly message or redirect
  echo 'An error occurred. Please try again later.';
  exit();
}

$sqlTickets = "SELECT * FROM passanger_details WHERE id='$userId'"; // Double-check table name
$resultTickets = $conn->query($sqlTickets);

// Further processing using $user and $resultTickets
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #0066cc, #00cc99);
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
            margin: auto;
        }
        .btn {
            background-color: #5cb85c;
            border: none;
            width: 100%;
            padding: 10px;
            color: white;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            margin-top: 20px;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: gray;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
                .previous {
            background-color: #04AA6D;
            color: white;
            text-decoration: none;
            padding: 10px;
            display: inline-block
            margin-bottom: 20px;
        }
        @media (max-width: 576px) {
            .login-container {
                padding: 15px;
            }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="previous">&#8249; Back</a>
        <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>
        <h2>Your Information:</h2>
        <table>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Mobile</th>
            </tr>
            <tr>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['mobile']); ?></td>
            </tr>
        </table>
       

        <a href="logout.php" class="btn">Logout</a>
    </div>
</body>
</html>
