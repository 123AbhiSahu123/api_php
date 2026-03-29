<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
$secret_key = "MY_SECRET_123";
require_once '../vendor/autoload.php';
require_once '../config/database.php';

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$headers = getallheaders();
$jwt = $headers['Authorization'] ?? '';

try {
    $secret_key = "YE_MERI_SABSE_SECURE_AUR_LAMBI_SECRET_KEY_123456";
    $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
    $userId = $decoded->data->id;

    $db = (new Database())->getConnection();
    $full_name = $_POST['full_name'] ?? '';
    
    // Image Upload Logic
    $img_path = "";
    if(!empty($_FILES['photo']['name'])) {
        $target_dir = "../uploads/";
        $file_name = time() . "_" . basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $img_path = "uploads/" . $file_name; // DB ke liye path
        }
    }

    // Update DB
    if($img_path != "") {
        $sql = "UPDATE users SET full_name = ?, profile_pic = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$full_name, $img_path, $userId]);
    } else {
        $sql = "UPDATE users SET full_name = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$full_name, $userId]);
    }

    echo json_encode(["message" => "Profile Updated Successfully!"]);

} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(["message" => "Update Failed", "error" => $e->getMessage()]);
}
?>