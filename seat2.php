<?php
$server = 'localhost';
$user = 'root';
$password = '';
$database = 'bca4';

$conn = new mysqli($server, $user, $password, $database);

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}

if (isset($_POST['selectedSeats'])) {
    $selectedSeats = $_POST['selectedSeats'];
    $seatsArray = explode(',', $selectedSeats);
    $ticketId = uniqid(); // Generate a unique ticket ID
    $seatPrice = 5; // Assume each seat costs 60 USD
    $totalBillUSD = count($seatsArray) * $seatPrice;

    // Conversion rate
    $conversionRate = 10; 
    $totalBillNPR = $totalBillUSD * $conversionRate;

    foreach ($seatsArray as $seat) {
        $sql =  "INSERT INTO booked_seats (ticket_id, seat_number) VALUES ('$ticketId', '$seat')";
         if (!$conn->query($sql)) {
            die('Error: ' . $conn->error);
        }
    }

    // Redirect to ticket page with both USD and NPR total bills
    header("Location: ticket.php?ticket_id=$ticketId&total_bill_usd=$totalBillUSD&total_bill_npr=$totalBillNPR&seats=$selectedSeats");
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Seat Selection</title>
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

.bus-container {
    display: flex;
    justify-content: center;
    align-items: center;
}

.bus {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}

.row {
    display: flex;
    margin-bottom: 10px;
}

.seat {
    width: 40px;
    height: 40px;
    background-color: #444;
    margin: 5px;
    border-radius: 5px;
    cursor: pointer;
}

.seat.selected {
    background-color: #6feaf6;
}

.btn {
    display: block;
    width: 100%;
    padding: 10px;
    margin-top: 20px;
    background-color: #5cb85c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-align: center;
}

.btn:hover {
    background-color: #4cae4c;
}

        </style>
</head>
<body>
    <div class="bus-container">
        <form action="seat.php" method="post">

            <div class="bus">
        <?php
        require 'back.php'
        ?>
                <div class="row">
                    <div class="seat" data-seat="1A">1A</div>
                    <div class="seat" data-seat="1B">1B</div>
                    <div class="seat" data-seat="1C">1C</div>
                    <div class="seat" data-seat="1D">1D</div>
                    <div class="seat" data-seat="1E">DE</div>
                    <div class="seat" data-seat="1F">1F</div>
                    <div class="seat" data-seat="1G">1F</div>
                    <div class="seat" data-seat="1H">1F</div>
                    <div class="seat" data-seat="1I">1F</div>
</div>
                <div class="row">
                    <div class="seat" data-seat="2A">2A</div>
                    <div class="seat" data-seat="2B">2B</div>
                    <div class="seat" data-seat="2C">2C</div>
                    <div class="seat" data-seat="2D">2D</div>
                    <div class="seat" data-seat="2E">2E</div>
                    <div class="seat" data-seat="2F">2F</div>
                    <div class="seat" data-seat="2G">1F</div>
                    <div class="seat" data-seat="2H"></div>
                    <div class="seat" data-seat="2I">1F</div>
                </div>
                <br>
                <div class="row">
                    <div class="seat" data-seat="3A">3A</div>
                    <div class="seat" data-seat="3B">3B</div>
                    <div class="seat" data-seat="3C">3C</div>
                    <div class="seat" data-seat="3D">3D</div>
                    <div class="seat" data-seat="3E">3E</div>
                    <div class="seat" data-seat="3F">3F</div>
                    <div class="seat" data-seat="3G">1F</div>
                    <div class="seat" data-seat="3H">1F</div>
                    <div class="seat" data-seat="3I">1F</div>
                </div>
                <div class="row">
                    <div class="seat" data-seat="4A">4A</div>
                    <div class="seat" data-seat="4B">4B</div>
                    <div class="seat" data-seat="4C">4C</div>
                    <div class="seat" data-seat="4D">4D</div>
                    <div class="seat" data-seat="4E">4E</div>
                    <div class="seat" data-seat="4F">4F</div>
                    <div class="seat" data-seat="4G">1F</div>
                    <div class="seat" data-seat="4H">1F</div>
                    <div class="seat" data-seat="4I">1F</div>
                </div>
                <!-- Add more rows as needed -->
            </div>
            <input type="hidden" name="selectedSeats" id="selectedSeats">
            <button type="submit" class="btn">Submit</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>