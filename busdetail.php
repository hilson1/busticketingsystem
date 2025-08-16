<?php
require 'connection.php';

if (isset($_POST['register'])) {
    $bus_id = $_POST['bus_id'];
    $bus_number = $_POST['bus_number'];
    $Capacity = $_POST['Capacity'];
    $type = $_POST['type'];

    $sql_insert = "INSERT INTO bus (`bus_id`, `bus_number`, `Capacity`, `type`) VALUES ('$bus_id', '$bus_number', '$Capacity', '$type')";

    if ($conn->query($sql_insert)) {
        echo '<script>alert("Record Added Successfully")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

if (isset($_POST['update'])) {
    $bus_id = $_POST['bus_id'];
    $bus_number = $_POST['bus_number'];
    $Capacity = $_POST['Capacity'];
    $type = $_POST['type'];

    $sql_update = "UPDATE bus SET `bus_number`='$bus_number', `Capacity`='$Capacity', `type`='$type' WHERE `bus_id`='$bus_id'";

    if ($conn->query($sql_update)) {
        echo '<script>alert("Record Updated Successfully")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

$bus = ['bus_id' => '', 'bus_number' => '', 'Capacity' => '', 'type' => ''];

if (isset($_GET['uid'])) {
    $sql_single = "SELECT * FROM bus WHERE bus_id={$_GET['uid']}";
    $single_bus = $conn->query($sql_single);
    if ($single_bus) {
        $bus = $single_bus->fetch_assoc();
    }
}

if (isset($_GET['did'])) {
    $sql_delete = "DELETE FROM bus WHERE bus_id={$_GET['did']}";

    if ($conn->query($sql_delete)) {
        echo '<script>alert("Record Deleted")</script>';
    } else {
        die('Error: ' . $conn->error);
    }
}

$sql_bus = "SELECT * FROM bus";
$data = $conn->query($sql_bus);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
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
            margin-bottom: 30px;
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
        .table-striped {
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
            <center><h2>BUS DETAILS</h2></center>
            <div class="mb-3">
                <label>Bus ID</label>
                <input type="text" name="bus_id" class="form-control" value="<?php echo htmlspecialchars($bus['bus_id']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Bus Number</label>
                <input type="text" name="bus_number" class="form-control" value="<?php echo htmlspecialchars($bus['bus_number']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Capacity</label>
                <input type="number" name="Capacity" class="form-control" value="<?php echo htmlspecialchars($bus['Capacity']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-select" required>
                    <option value="SUPERDELUXBUS" <?php if ($bus['type'] == 'SUPERDELUXBUS') echo 'selected'; ?>>SUPERDELUXBUS</option>
                    <option value="MICROBUS" <?php if ($bus['type'] == 'MICROBUS') echo 'selected'; ?>>MICROBUS</option>
                    <option value="DELUXBUS" <?php if ($bus['type'] == 'DELUXBUS') echo 'selected'; ?>>DELUXBUS</option>
                    <option value="BUS" <?php if ($bus['type'] == 'BUS') echo 'selected'; ?>>BUS</option>
                </select>
            </div>

            <div class="mb-3">
                <input type="submit" name="register" value="Register" class="btn btn-primary">
                <input type="submit" name="update" value="Update" class="btn btn-primary">
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped">
                <tr>
                    <th>Bus ID</th>
                    <th>Bus Number</th>
                    <th>Capacity</th>
                    <th>Type</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php
                while ($row = $data->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['bus_id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['bus_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Capacity']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['type']) . "</td>";
                    echo "<td><a href='?uid=" . htmlspecialchars($row['bus_id']) . "' >Edit</a></td>";
                    echo "<td><a href='?did=" . htmlspecialchars($row['bus_id']) . "'  onclick='return confirm(\"Are you sure?\")'>Delete</a></td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
