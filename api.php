<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Fetch about data (single record, id=1)
        $result = $conn->query("SELECT * FROM about WHERE id = 1");
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo json_encode($data);
        } else {
            // Default data if no record exists
            echo json_encode([
                'id' => 1,
                'company_name' => 'InnovateHub Technologies',
                'description' => 'We build innovative digital solutions for businesses.',
                'mission' => 'Empowering businesses with technology.',
                'vision' => 'To become a global technology leader.',
                'image_url' => 'https://picsum.photos/seed/company/800/400'
            ]);
        }
        break;

    case 'PUT':
        // Update about data
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        if (empty($input['company_name']) || empty($input['description']) || empty($input['mission']) || empty($input['vision'])) {
            http_response_code(400);
            echo json_encode(['error' => 'All fields are required']);
            break;
        }
        
        $stmt = $conn->prepare("UPDATE about SET 
            company_name = ?, 
            description = ?, 
            mission = ?, 
            vision = ?, 
            image_url = ?,
            updated_at = CURRENT_TIMESTAMP 
            WHERE id = 1");
        
        $stmt->bind_param(
            "sssss", 
            $input['company_name'], 
            $input['description'], 
            $input['mission'], 
            $input['vision'], 
            $input['image_url']
        );
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'About page updated successfully!']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update: ' . $conn->error]);
        }
        break;
}
?>