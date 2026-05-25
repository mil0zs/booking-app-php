<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Brak autoryzacji. Zaloguj się ponownie."]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['date']) && isset($_POST['time']) && isset($_POST['service_id'])) {
    
    $userId = $_SESSION['user_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $serviceId = $_POST['service_id'];

    $database = new Database();
    $db = $database->getConnection();

    $checkQuery = "SELECT id FROM appointments WHERE appointment_date = :date AND appointment_time = :time AND status != 'cancelled'";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindValue(':date', $date);
    $checkStmt->bindValue(':time', $time);
    $checkStmt->execute();

    if ($checkStmt->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "Przepraszamy, ta godzina została przed chwilą zarezerwowana przez kogoś innego!"]);
        exit();
    }

    $query = "INSERT INTO appointments (user_id, service_id, appointment_date, appointment_time, status) 
              VALUES (:user_id, :service_id, :date, :time, 'pending')";
              
    $stmt = $db->prepare($query);
    $stmt->bindValue(':user_id', $userId);
    $stmt->bindValue(':service_id', $serviceId);
    $stmt->bindValue(':date', $date);
    $stmt->bindValue(':time', $time);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Rezerwacja zapisana pomyślnie."]);
    } else {
        echo json_encode(["success" => false, "message" => "Błąd bazy danych podczas zapisu rezerwacji."]);
    }
    exit();
}

echo json_encode(["success" => false, "message" => "Złe żądanie"]);