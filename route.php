<?php
require 'connection.php';

$locations = [];

$sql = "SELECT * FROM busroute";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row['origin'];
        $locations[] = $row['destination'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Your Route</title>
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
            max-width: 400px;
        }
        .btn-primary {
            background-color: #5cb85c;
            border: none;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
        }
        .btn-primary:hover {
            background-color: #4cae4c;
        }
        .form-control, .form-select {
            text-align: left;
            padding: 5px;
            border-radius: 5px;
            width: 100%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <center><h2>PLAN YOUR ROUTE</h2></center>
        <form action="search.php" method="post">
            <div class="mb-3">
                <label>From:</label>
                <select name="from" class="form-select" required>
                    <option value="">--Select--</option>
                    <?php foreach ($locations as $location) { ?>
                        <option value="<?php echo htmlspecialchars($location); ?>"><?php echo htmlspecialchars($location); ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label>To:</label>
                <select name="to" class="form-select" required>
                    <option value="">--Select--</option>
                    <?php foreach ($locations as $location) { ?>
                        <option value="<?php echo htmlspecialchars($location); ?>"><?php echo htmlspecialchars($location); ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Departure Date:</label>
                <input type="date" name="date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-3">
                <input type="submit" value="Search" class="btn btn-primary">
            </div>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
