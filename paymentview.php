<?php
include 'connection.php';

$sql = "SELECT transaction_id, booking_id, payment_method,amount,transaction_time,status FROM payment";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Payment Records</h2>";
    echo "<table border='1'>
            <tr>
                <th>transaction_id</th>
                <th>booking_id</th>
                <th>payment_method</th>
                <th>amount</th>
                <th>transaction_time</th>
                <th>status</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["transaction_id"]. "</td>
                <td>" . $row["booking_id"]. "</td>
                <td>" . $row["payment_method"]. "</td>
                <td>" . $row["amount"]. "</td>
                <td>" . $row["transaction_time"]. "</td>
                <td>" . $row["status"]. "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}
$conn->close();
?>
