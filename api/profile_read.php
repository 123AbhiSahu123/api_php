<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
$secret_key = "MY_SECRET_123";
require_once '../vendor/autoload.php';
require_once '../config/database.php';
// $secret_key = JWT_SECRET;
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$headers = getallheaders();
$jwt = $headers['Authorization'] ?? '';

if($jwt) {
    try {
        $secret_key = "YE_MERI_SABSE_SECURE_AUR_LAMBI_SECRET_KEY_123456";
        $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
        $userId = $decoded->data->id;

        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT id, username, full_name, profile_pic FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($user);
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["message" => "Access Denied", "error" => $e->getMessage()]);
    }
} else {
    http_response_code(401);
    echo json_encode(["message" => "Token Not Found"]);
}
?>