<?php
require 'connection.php';

// Handle search input
$searchTo = '';
if (isset($_POST['search'])) {
  // Improved validation
  $searchTo = mysqli_real_escape_string($conn, $_POST['to']);
}

// Adjust the SQL query to filter by "to" if search input is provided
$sql_hiadmin = "SELECT * FROM hiadmin";
if ($searchTo) {
  $sql_hiadmin .= " WHERE `to` LIKE '%$searchTo%'";
}

$data = $conn->query($sql_hiadmin);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bus Route Search</title>
  <link href="css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <style type="text/css">
    body {
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      background: linear-gradient(to right, #0066cc, #00cc99);
    }
    .container {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 800px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .table-responsive {
      margin-bottom: 20px;
    }
    .table {
      width: 100%;
      border-collapse: collapse;
    }
    .table th, .table td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    .table th {
      background-color: #f2f2f2;
    }
    .table tr:hover {
      background-color: #f5f5f5;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .btn-primary {
      background-color: #5cb85c;
      border: none;
      border-radius: 5px;
      padding: 10px 15px;
      color: white;
    }
    .btn-primary:hover {
      background-color: #4cae4c;
    }
    .form-control {
      width: 100%;
      max-width: 600px;
      padding: 10px;
    }
    .button{
      background-color: transparent;
      border: none;
      color: black;
    }
  </style>
</head>

    <div class="container">
        <?php
        include 'back.php';
        ?>
        <h2>Search Bus Routes</h2>

      <form method="post" action="">
  <div class="form-group">
    <label for="from">FROM:</label>
    <input type="text" id="from" name="from" class="form-control" required>
  </div>
  <div class="form-group">
    <label for="to">TO:</label>
    <input type="text" id="to" name="to" class="form-control" required>
  </div>
            <div class="form-group">
                <input type="submit" name="search" value="Search" class="btn btn-primary">
            </div>
        </form>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                     
                        <th>from</th>
                        <th>to</th>
                        <th>date</th>
                        <th>busno</th>
                        <th>detail</th>
                        <th>type</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $data->fetch_assoc()) { ?>
                        <tr>
                  
                            <td><?php echo htmlspecialchars($row['from']); ?></td>
                            <td><?php echo htmlspecialchars($row['to']); ?></td>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                            <td><?php echo htmlspecialchars($row['busno']); ?></td>
                            <td><?php echo htmlspecialchars($row['detail']); ?></td>
                            <td><?php echo htmlspecialchars($row['type']); ?></td>
                            <td><button class="button"><a href="ticketreserve.php"> book ticket</button></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
