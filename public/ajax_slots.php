<?php
date_default_timezone_set('Europe/Warsaw');

use App\Database;
use App\ReservationRepository;
use App\Validation;
use App\ReservationService;

require_once __DIR__ . '/../vendor/autoload.php';
$config = require_once __DIR__ . '/../config/config.php';

if (!isset($_GET['date'])) {
    header("HTTP/1.1 400 Bad Request");
    echo json_encode(['error' => 'Missing date parameter']);
    exit;
}

try {
    $db = Database::getInstance($config)->getConnection();
    $repository = new ReservationRepository($db);
    $validator = new Validation(); 
    $service = new ReservationService(
        $repository,
        $validator,
        $config['reservation_duration_hours']
    );


    $dateString = trim(strip_tags($_GET['date']));
    $slots = $service->getSlotsForDate($dateString);

    header('Content-Type: application/json');
    echo json_encode(['slots' => $slots]);
    exit;
} catch (Exception $e) {
    header("HTTP/1.1 500 Internal Server Error");
    echo json_encode(['error' => 'Server error while fetching slots.', 'message' => $e->getMessage()]);
    exit;
}
