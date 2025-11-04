<?php
date_default_timezone_set('Europe/Warsaw');

use App\Database;
use App\ReservationRepository;
use App\Validation;
use App\ReservationService;

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

$config = require_once __DIR__ . '/../config/config.php';

try {
    $db = Database::getInstance($config)->getConnection();

    $repository = new ReservationRepository($db);
    $validator = new Validation();
    $service = new ReservationService(
        $repository,
        $validator,
        $config['reservation_duration_hours']
    );
} catch (PDOException $e) {
    die("Błąd krytyczny aplikacji: Nie można połączyć się z bazą danych. Wiadomość: " . $e->getMessage());
}

$errors = [];
$successMessage = null;
$inputData = []; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = $_POST; 
    $errors = $service->createReservation($_POST);

    if (empty($errors)) {
        $_SESSION['success_message'] = "Dziękujemy! Twoja rezerwacja została pomyślnie utworzona.";
        header('Location: index.php'); 
        exit;
    }

} else {
    if (isset($_SESSION['success_message'])) {
        $successMessage = $_SESSION['success_message'];
        unset($_SESSION['success_message']); 
    }
}

require_once __DIR__ . '/../views/reservation_form.php';
