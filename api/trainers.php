<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

// Handle CORS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

function calculateSalary($specialization, $experience) {
    $baseSalary = 35000; // Default base salary

    // Adjust base salary based on specialization
    switch($specialization) {
        case 'Yoga':
            $baseSalary = 35000;
            break;
        case 'Strength Training':
            $baseSalary = 40000;
            break;
        case 'CrossFit':
            $baseSalary = 45000;
            break;
        case 'Pilates':
            $baseSalary = 38000;
            break;
        case 'Cardio Training':
            $baseSalary = 36000;
            break;
        case 'HIIT':
            $baseSalary = 42000;
            break;
        case 'Weight Loss':
            $baseSalary = 40000;
            break;
        case 'Nutrition':
            $baseSalary = 45000;
            break;
    }

    // Add 5% per year of experience
    $experienceMultiplier = 1 + ($experience * 0.05);
    return round($baseSalary * $experienceMultiplier);
}

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Get specific trainer
                $stmt = $pdo->prepare("SELECT * FROM trainers WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $trainer = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($trainer) {
                    echo json_encode(['success' => true, 'data' => $trainer]);
                } else {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Trainer not found']);
                }
            } else {
                // Get all trainers
                $stmt = $pdo->query("SELECT * FROM trainers");
                $trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($trainers);
            }
            break;

        case 'POST':
            // Add new trainer
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Calculate salary based on specialization and experience
            $salary = calculateSalary($data['specialization'], intval($data['experience']));
            
            $stmt = $pdo->prepare("INSERT INTO trainers (firstName, lastName, Gender, specialization, experience, email, phone, salary) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            $result = $stmt->execute([
                $data['firstName'],
                $data['lastName'],
                $data['gender'],
                $data['specialization'],
                $data['experience'],
                $data['email'],
                $data['phone'],
                $salary
            ]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Trainer added successfully',
                    'data' => ['id' => $pdo->lastInsertId()]
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to add trainer'
                ]);
            }
            break;

        case 'PUT':
            // Update trainer
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Trainer ID is required'
                ]);
                break;
            }
            
            // Calculate salary based on specialization and experience
            $salary = calculateSalary($data['specialization'], intval($data['experience']));
            
            $stmt = $pdo->prepare("UPDATE trainers SET 
                firstName = ?, 
                lastName = ?, 
                Gender = ?, 
                specialization = ?, 
                experience = ?, 
                email = ?, 
                phone = ?, 
                salary = ?
                WHERE id = ?");
            
            $result = $stmt->execute([
                $data['firstName'],
                $data['lastName'],
                $data['gender'],
                $data['specialization'],
                $data['experience'],
                $data['email'],
                $data['phone'],
                $salary,
                $data['id']
            ]);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Trainer updated successfully'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update trainer'
                ]);
            }
            break;

        case 'DELETE':
            // Delete trainer
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
                $result = $stmt->execute([$_GET['id']]);
                
                if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Trainer deleted successfully'
                    ]);
                } else {
                    http_response_code(500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to delete trainer'
                    ]);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Trainer ID is required'
                ]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed'
            ]);
            break;
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?> 