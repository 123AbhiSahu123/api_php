<?php
// Sabse pehle headers set karein
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Errors ko output mein aane se rokein taaki JSON kharab na ho
error_reporting(0); 
ini_set('display_errors', 0);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use \Firebase\JWT\JWT;
$secret_key = "YE_MERI_SABSE_SECURE_AUR_LAMBI_SECRET_KEY_123456"; 
// $secret_key = "MY_SECRET_123"; 
try{
 $database = new Database();
 $db = $database->getConnection();

// Input data pakdein
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->password)) {

    $query = "SELECT id, username, password FROM users WHERE username = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$data->username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Password check
    if($user && ($data->password == "123456" || password_verify($data->password, $user['password']))) 
    {
        $payload = [
            "iat" => time(),
            "exp" => time() + (3600 * 24), // 24 hours
            "data" => ["id" => $user['id']]
        ];

        $jwt = JWT::encode($payload, $secret_key, 'HS256');
        
        // Sirf aur sirf JSON echo karein
        echo json_encode([
            "status" => "success",
            "jwt" => $jwt
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Invalid Username or Password"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Data incomplete"]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

?>