<?php
include 'connection.php';

// Fetch all records from the payment table
$sql = "SELECT * FROM payment";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Information</title>
  <!-- Add any additional CSS or JS you need here -->
</head>
<body>

<h2>Payment Information</h2>

<?php if ($result->num_rows > 0): ?>
<table border="1">
  <tr>
    <th>Transaction ID</th>
    <th>Booking ID</th>
    <th>Payment Method</th>
    <th>Amount</th>
    <th>Transaction Time</th>
    <th>Status</th>
  </tr>

  <?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?php echo $row["transaction_id"]; ?></td>
    <td><?php echo $row["booking_id"]; ?></td>
    <td><?php echo $row["payment_method"]; ?></td>
    <td><?php echo $row["amount"]; ?></td>
    <td><?php echo $row["transaction_time"]; ?></td>
    <td><?php echo $row["status"]; ?></td>
  </tr>
  <?php endwhile; ?>

</table>
<?php else: ?>
<p>No payment information found.</p>
<?php endif; ?>

<?php
// Close connection
$conn->close();
?>

</body>
</html>
