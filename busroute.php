<?php
require 'connection.php';

if (isset($_POST['register'])) {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $distance = $_POST['distance'];

    $sql_insert = "INSERT INTO busroute (`origin`, `destination`, `distance`) VALUES ('$origin', '$destination', '$distance')";
    
    if ($conn->query($sql_insert)) {
        echo '<script>alert("Record Added Successfully")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

if (isset($_POST['update'])) {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $distance = $_POST['distance'];
    $id = $_POST['id'];

    $sql_update = "update busroute SET `origin`='$origin', `destination`='$destination', `distance`='$distance' WHERE id=$id";
    
    if ($conn->query($sql_update)) {
        echo '<script>alert("Record updated Successfully")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

$busroute = ['origin'=>'', 'destination'=>'', 'distance'=>''];

if (isset($_GET['uid'])) {
    $sql_single = "SELECT * FROM busroute WHERE id={$_GET['uid']}";
    $single_busroute = $conn->query($sql_single);
    $busroute = $single_busroute->fetch_assoc();
}

if (isset($_GET['did'])) {
    $sql_delete = "DELETE FROM busroute WHERE id={$_GET['did']}";

    if ($conn->query($sql_delete)) {
        echo '<script>alert("Record Deleted")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

$sql_busroute = "SELECT * From busroute";
$data = $conn->query($sql_busroute);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to right, #0066cc, #00cc99);
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }
        .table-responsive {
            margin-destinationp: 30px;
        }
        .mb-3 label {
            font-weight: bold;
        }
        .btn-primary, .btn-danger {
            border: none;
            border-radius: 5px;
            padding: 10px;
            width: 120px;
        }
        .btn-primary {
            background-color: #5cb85c;
        }
        .btn-primary:hover {
            background-color: #4cae4c;
        }
        .btn-danger {
            background-color: #d9534f;
        }
        .btn-danger:hover {
            background-color: #c9302c;
        }
        .form-control, .form-select {
            text-align: left;
            padding: 5px;
            border-radius: 5px;
            width: 100%;
            margin-botdestinationm: 10px;
        }

            .row{
            border: 1px solid black;
            padding: 5px;
            border-spacing: 10px;

        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        include 'back.php';
        ?>
        <form action="" method="post">
            <center><h2>  ROUTE DETAILS</h2></center>
            <input type="hidden" name="id" value="<?php if (isset($_GET['uid'])) echo $busroute['id']; ?>">
            
            <div class="mb-3">
                <label>origin</label>
                <input type="text" name="origin" class="form-control" value="<?php echo $busroute['origin'] ?>" required>
            </div>

            <div class="mb-3">
                <label>destination</label>
                <input type="text" name="destination" class="form-control" value="<?php echo $busroute['destination'] ?>" required>
            </div>

            <div class="mb-3">
                <label>distance</label>
                <input type="distance" name="distance" class="form-control" min="2023-01-01" max="2025-12-31" value="<?php echo $busroute['distance'] ?>" required>
            </div><br>


            <div class="mb-3">
                <input type="submit" name="register" value="Register" class="btn btn-primary">
                <input type="submit" name="update" value="update" class="btn btn-primary">
            </div>
        </form><br>

        <div class="row">
            <table class="table table-striped">
                <tr>
                    <th>Id</th>
                    <th>origin</th>
                    <th>destination</th>
                    <th>distance</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php
                while ($row = $data->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['origin']}</td>";
                    echo "<td>{$row['destination']}</td>";
                    echo "<td>{$row['distance']}</td>";
                    echo "<td><a href='?uid={$row['id']}'>Edit</a></td>";
                    echo "<td><a href='?did={$row['id']}' ' onclick='return confirm(\"Are you sure?\")'>Delete</a></td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
