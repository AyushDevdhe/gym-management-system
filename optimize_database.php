<?php
require_once 'config.php';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Add indexes to members table
    $pdo->exec("ALTER TABLE members 
                ADD INDEX idx_member_status (status),
                ADD INDEX idx_membership_type (membershipType),
                ADD INDEX idx_member_name (firstName, lastName)");

    // Add indexes to trainers table
    $pdo->exec("ALTER TABLE trainers 
                ADD INDEX idx_trainer_specialization (specialization),
                ADD INDEX idx_trainer_status (status),
                ADD INDEX idx_trainer_name (firstName, lastName)");

    // Add indexes to schedules table
    $pdo->exec("ALTER TABLE schedules 
                ADD INDEX idx_schedule_date (date),
                ADD INDEX idx_schedule_trainer (trainer),
                ADD INDEX idx_schedule_class (className)");

    // Add indexes to equipment table
    $pdo->exec("ALTER TABLE equipment 
                ADD INDEX idx_equipment_type (type),
                ADD INDEX idx_equipment_status (`condition`)");

    // Add indexes to attendance table
    $pdo->exec("ALTER TABLE attendance 
                ADD INDEX idx_attendance_date (checkInTime),
                ADD INDEX idx_attendance_member (memberId)");

    echo "Database optimization completed successfully!";
} catch(PDOException $e) {
    echo "Error optimizing database: " . $e->getMessage();
}
?> 