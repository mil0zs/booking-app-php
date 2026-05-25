<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['date'])) {
    $date = $_POST['date'];
    
    $database = new Database();
    $db = $database->getConnection();

    $query = "SELECT appointment_time FROM appointments WHERE appointment_date = :date AND status != 'cancelled'";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':date', $date);
    $stmt->execute();
    
    $takenHours = [];
    while ($row = $stmt->fetch()) {
        $takenHours[] = substr($row['appointment_time'], 0, 5);
    }

    $possibleSlots = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00'];

    $availableHours = [];
    foreach ($possibleSlots as $slot) {
        if (!in_array($slot, $takenHours)) {
            $availableHours[] = $slot;
        }
    }

    echo json_encode([
        "success" => true,
        "hours" => $availableHours
    ]);
    exit();
}

echo json_encode(["success" => false, "message" => "Złe żądanie"]);