<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';

function sendJson(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

if ($endpoint === 'donors' && $method === 'GET') {
    $bloodType = trim($_GET['blood_type'] ?? '');
    $city = trim($_GET['city'] ?? '');

    $sql = "SELECT * FROM donors WHERE 1=1";
    $params = [];

    if ($bloodType !== '') {
        $sql .= " AND blood_type = ?";
        $params[] = $bloodType;
    }

    if ($city !== '') {
        $sql .= " AND city = ?";
        $params[] = $city;
    }

    $sql .= " ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendJson(200, [
        "success" => true,
        "message" => "Donors fetched successfully.",
        "data" => $donors
    ]);
}

if ($endpoint === 'emergency-donors' && $method === 'GET') {
    $stmt = $pdo->prepare("
        SELECT * FROM donors
        WHERE DATEDIFF(CURDATE(), last_donation_date) >= 90
        ORDER BY id DESC
    ");
    $stmt->execute();
    $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendJson(200, [
        "success" => true,
        "message" => "Emergency donors fetched successfully.",
        "data" => $donors
    ]);
}

if ($endpoint === 'donors' && $method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $name = trim($input['name'] ?? '');
    $bloodType = trim($input['blood_type'] ?? '');
    $city = trim($input['city'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $lastDonationDate = trim($input['last_donation_date'] ?? '');

    if ($name === '' || $bloodType === '' || $city === '' || $phone === '' || $lastDonationDate === '') {
        sendJson(422, [
            "success" => false,
            "message" => "All fields are required."
        ]);
    }

    $stmt = $pdo->prepare("
        INSERT INTO donors (name, blood_type, city, phone, last_donation_date)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$name, $bloodType, $city, $phone, $lastDonationDate]);

    sendJson(201, [
        "success" => true,
        "message" => "Donor registered successfully."
    ]);
}

if ($endpoint === 'donors' && $method === 'DELETE') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($id <= 0) {
        sendJson(422, [
            "success" => false,
            "message" => "Valid donor id is required."
        ]);
    }

    $checkStmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
    $checkStmt->execute([$id]);
    $donor = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$donor) {
        sendJson(404, [
            "success" => false,
            "message" => "Donor not found."
        ]);
    }

    $stmt = $pdo->prepare("DELETE FROM donors WHERE id = ?");
    $stmt->execute([$id]);

    sendJson(200, [
        "success" => true,
        "message" => "Donor deleted successfully."
    ]);
}

sendJson(404, [
    "success" => false,
    "message" => "Endpoint not found."
]);