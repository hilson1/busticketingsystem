 <?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction_id = $_POST['transaction_id'];
    $booking_id = $_POST['booking_id'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];
    $transaction_time = $_POST['transaction_time'];
    $status = $_POST['status'];

    $sql = "INSERT INTO payment (transaction_id, booking_id, payment_method,amount,transaction_time,status) VALUES ('$transaction_id', '$booking_id', '$payment_method','$amount','$transaction_time','$status')";

    if ($conn->query($sql) === TRUE) {
        echo "New payment record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Form</title>
</head>
<style type="text/css">
    body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #0066cc, #00cc99);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;

        }
        .form{
           border: 1px solid black;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .btn {
            background-color: #5cb85c;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: gray;
        }
        .form-control{
            width: 100%;
            max-width: 380px;
            padding: 10px;
            border-radius: 5px;
        }
        
</style>
<body>
  
    <form action="payment.php" method="post" class="form">
          <center><h2>Payment Form</h2></center>
      <label for="transaction_id">TRANSACTION_ID:</label><br>
        <input type="text" id="transaction_id" name="transaction_id" class="form-control" required><br><br>
        <label for="booking_id">BOOKING_ID:</label><br>
        <input type="text" id="booking_id" name="booking_id"class="form-control" required><br><br>
        <label for="payment_method">PAYMENT DATE:</label><br>
        <input type="date" id="payment_method" name="payment_method"class="form-control" required><br><br>
        <label for="amount">AMOUNT:</label><br>
        <input type="number" id="amount" name="amount" step="0.01" class="form-control"class="form-control"required><br><br>
        <label for="transaction_time">TRANSACTION_TIME:</label><br>
        <input type="text" id="transaction_time" name="transaction_time"class="form-control" required><br><br>
        <label for="status">STATUS:</label><br>
        <input type="text" id="status" name="status" class="form-control" required><br><br>
        
        <input type="submit" value="Submit" class="btn">
        <a href="paymentview.php">View Payment Records</a>
    </form>

    <br>
    
</body>
</html>
