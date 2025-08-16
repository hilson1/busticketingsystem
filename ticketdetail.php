<?php
    $server = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'bca4';


try {
    $conn = new PDO("mysql:host=$server;dbname=$database", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve ticket records
    $sql = "SELECT * FROM booked_seats";
    $stmt = $conn->query($sql);
    $booked_seats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Display ticket information
    foreach ($booked_seats as $ticket) {
        echo "<p>ticket_id: {$ticket['ticket_id']}</p>";
        echo "<p>seat_number: {$ticket['seat_number']}</p>";
        echo "<hr>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
