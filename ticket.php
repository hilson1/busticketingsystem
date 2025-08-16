<?php
require 'connection.php';
session_start();

$ticketId = $_GET['ticket_id'];
$totalBillNPR = $_GET['total_bill_npr'];
$seats = $_GET['seats'];
$seatsArray = explode(',', $seats);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to right, #0066cc, #00cc99);
        }

        .ticket-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 60%;
            height: 50%;
        }

        .ticket-container h2 {
            margin-bottom: 20px;
        }

        .ticket-container p {
            margin: 5px 0;
        }

        .btn {
            display: block;
            width: 100px;
            padding: 10px;
            margin: 20px auto 0;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #4cae4c;
        }
        @media print {
    @page {
        size: A3 portrait; /* Set the page size to A4 */
        margin: 0; /* Remove default margins */
        border: 1px solid black; /* Add a border for all printed pages */
    }
}
    .print{
        width: 200px;
    }

    </style>
</head>

<body>
    <div class="ticket-container">
        <h2>Bus Ticket</h2>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['un']); ?></p>
        <p><strong>Ticket ID:</strong> <?php echo htmlspecialchars($ticketId); ?></p>
        <p><strong>Selected Seats:</strong> <?php echo htmlspecialchars($seats); ?></p>
        <p><strong>Total Bill (NPR):</strong> <?php echo htmlspecialchars($totalBillNPR); ?></p>
        <button onclick="window.print();" class="print">Print</button>
    </div>
</body>
</html>
