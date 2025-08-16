<?php
require 'connection.php';

if (isset($_POST['register'])) {
    $from = $_POST['from'];
    $to = $_POST['to'];
    $date = $_POST['date'];
    $busno = $_POST['busno'];
    $detail = $_POST['detail'];
    $type = $_POST['type'];

    $sql_insert = "INSERT INTO hiadmin (`from`, `to`, `date`, `busno`, `detail`, `type`) VALUES ('$from', '$to', '$date', '$busno', '$detail', '$type')";
    
    if ($conn->query($sql_insert)) {
        echo '<script>alert("Record Added Successfully")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

if (isset($_POST['update'])) {
    $from = $_POST['from'];
    $to = $_POST['to'];
    $date = $_POST['date'];
    $busno = $_POST['busno'];
    $detail = $_POST['detail'];
    $type = $_POST['type'];
    $id = $_POST['id'];

    $sql_update = "UPDATE hiadmin SET `from`='$from', `to`='$to', `date`='$date', `busno`='$busno', `detail`='$detail', `type`='$type' WHERE id=$id";
    
    if ($conn->query($sql_update)) {
        echo '<script>alert("Record Updated Successfully")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

$hiadmin = ['from'=>'', 'to'=>'', 'date'=>'', 'busno'=>'', 'detail'=>'', 'type'=>''];

if (isset($_GET['uid'])) {
    $sql_single = "SELECT * FROM hiadmin WHERE id={$_GET['uid']}";
    $single_hiadmin = $conn->query($sql_single);
    $hiadmin = $single_hiadmin->fetch_assoc();
}

if (isset($_GET['did'])) {
    $sql_delete = "DELETE FROM hiadmin WHERE id={$_GET['did']}";

    if ($conn->query($sql_delete)) {
        echo '<script>alert("Record Deleted")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

$sql_hiadmin = "SELECT * FROM hiadmin";
$data = $conn->query($sql_hiadmin);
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
            margin-top: 30px;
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
            margin-bottom: 10px;
        }

        .table-responsive{
            border: 1px solid black;

        }
        .tablerow{
            background-color: floralwhite;
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        include 'back.php';
        ?>
        <form action="" method="post">
            <center><h2>DESTINATION DETAILS</h2></center>
            <input type="hidden" name="id" value="<?php if (isset($_GET['uid'])) echo $hiadmin['id']; ?>">
            
            <div class="mb-3">
                <label>From</label>
                <input type="text" name="from" class="form-control" value="<?php echo $hiadmin['from'] ?>" required>
            </div>

            <div class="mb-3">
                <label>To</label>
                <input type="text" name="to" class="form-control" value="<?php echo $hiadmin['to'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" min="2023-01-01" max="2025-12-31" value="<?php echo $hiadmin['date'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Bus No</label>
                <input type="text" name="busno" class="form-control" value="<?php echo $hiadmin['busno'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Detail</label>
                <input type="text" name="detail" class="form-control" value="<?php echo $hiadmin['detail'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-select" required>
                    <option value="SUPERDELUXBUS" <?php if ($hiadmin['type'] == 'SUPERDELUXBUS') echo 'selected'; ?>>SUPERDELUXBUS</option>
                    <option value="MICROBUS" <?php if ($hiadmin['type'] == 'MICROBUS') echo 'selected'; ?>>MICROBUS</option>
                    <option value="DELUXBUS" <?php if ($hiadmin['type'] == 'DELUXBUS') echo 'selected'; ?>>DELUXBUS</option>
                    <option value="BUS" <?php if ($hiadmin['type'] == 'BUS') echo 'selected'; ?>>BUS</option>
                </select>
            </div>

            <div class="mb-3">
                <input type="submit" name="register" value="Register" class="btn btn-primary">
                <input type="submit" name="update" value="Update" class="btn btn-primary">
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped">
                <tr class="tablerow">
                    <th>Id</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Bus No</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php
                while ($row = $data->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['from']}</td>";
                    echo "<td>{$row['to']}</td>";
                    echo "<td>{$row['busno']}</td>";
                    echo "<td>{$row['date']}</td>";
                    echo "<td>{$row['type']}</td>";
                    echo "<td><a href='?uid={$row['id']}' >Edit</a></td>";
                    echo "<td><a href='?did={$row['id']}'  onclick='return confirm(\"Are you sure?\")'>Delete</a></td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
