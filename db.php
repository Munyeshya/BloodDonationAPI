<?php
// $host = "localhost";
// $dbname = "blood_donation_api";
// $username = "root";
// $password = "";

// try {
//     $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     http_response_code(500);
//     echo json_encode([
//         "success" => false,
//         "message" => "Database connection failed."
//     ]);
//     exit;
// }


header("Content-Type: application/json; charset=UTF-8");

$host = "sql202.infinityfree.com";
$dbname = "if0_41438831_blood_donation_api";
$username = "if0_41438831";
$password = "jY8ENxbe9iPC";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);
    exit;
}

?>