<?php
namespace App;

use DateTime;
use DateTimeZone;
use Exception;

class ReservationService
{
    private ReservationRepository $repository;
    private Validation $validator;
    private int $reservationDurationHours;

    private const ALL_SLOTS = [
        '12:00',
        '13:00',
        '14:00',
        '15:00',
        '16:00',
        '17:00',
        '18:00',
        '19:00',
        '20:00',
        '21:00' 
    ];

    private const TIMEZONE = 'Europe/Warsaw';

    public function __construct(
        ReservationRepository $repository,
        Validation $validator,
        int $reservationDurationHours
    ) {
        $this->repository = $repository;
        $this->validator = $validator;
        $this->reservationDurationHours = $reservationDurationHours;
    }

    private function getTz(): DateTimeZone
    {
        return new DateTimeZone(self::TIMEZONE);
    }

    public function createReservation(array $postData): array
    {
        $data = $this->sanitizeInputs($postData);

        $errors = $this->validator->validate($data);
        if (!empty($errors)) {
            return $errors;
        }
        try {
            $reservationDateTime = new DateTime($data['date'] . ' ' . $data['time'], $this->getTz());
            $now = new DateTime('now', $this->getTz());

            if ($reservationDateTime < (clone $now)->setTime(0, 0)) {
                $errors['date'] = 'Nie można dokonać rezerwacji w przeszłości.';
                return $errors;
            }
            if ($reservationDateTime < (clone $now)->modify('+1 hour')) {
                $errors['time'] = 'Proszę wybrać termin z co najmniej 1-godzinnym wyprzedzeniem.';
                return $errors;
            }

            $availableTableId = $this->repository->findAvailableTable(
                $reservationDateTime,
                (int)$data['guests'],
                $this->reservationDurationHours
            );

            if ($availableTableId === null) {
                $errors['general'] = 'Niestety, brak dostępnych stolików dla wybranej liczby gości w tym terminie. Prosimy wybrać inną godzinę lub datę.';
                return $errors;
            }

            $success = $this->repository->create(
                $data['name'],
                $data['email'],
                $data['phone'],
                (int)$data['guests'],
                $reservationDateTime, 
                $availableTableId,
                $data['notes'],
                $this->reservationDurationHours
            );

            if (!$success) {
                $errors['general'] = 'Wystąpił nieoczekiwany błąd serwera podczas zapisu rezerwacji. Prosimy spróbować ponownie.';
                return $errors;
            }

            return [];
        } catch (Exception $e) {
            error_log('Błąd serwisu rezerwacji: ' . $e->getMessage());
            return ['general' => "Błąd DEBUG: " . $e->getMessage()];
        }
    }

    public function getSlotsForDate(string $dateString): array
    {
        try {
            $tz = $this->getTz();
            $date = (new DateTime($dateString, $tz))->setTime(0, 0);
            $today = (new DateTime('now', $tz))->setTime(0, 0);
        } catch (Exception $e) {
            return []; 
        }

        if ($date < $today) {
            return [];
        }

        $fullyBookedSlots = $this->repository->getFullyBookedSlots($date);

        $availableSlots = array_diff(self::ALL_SLOTS, $fullyBookedSlots);

        $isToday = ($date->format('Y-m-d') === $today->format('Y-m-d'));

        if ($isToday) {
            $now = new DateTime('now', $tz); 
            $buffer = (clone $now)->modify('+1 hour'); 

            $availableSlots = array_filter($availableSlots, function ($slot) use ($date, $buffer, $tz) {
                $slotDateTime = (clone $date)->setTime(
                    (int)explode(':', $slot)[0], 
                    (int)explode(':', $slot)[1] 
                );

                return $slotDateTime > $buffer;
            });
        }
        return array_values($availableSlots);
    }


    private function sanitizeInputs(array $postData): array
    {
        $sanitized = [];
        $sanitized['name'] = trim(strip_tags($postData['name'] ?? ''));
        $sanitized['email'] = trim(strip_tags($postData['email'] ?? ''));
        $sanitized['phone'] = trim(strip_tags($postData['phone'] ?? ''));
        $sanitized['guests'] = trim(strip_tags($postData['guests'] ?? ''));
        $sanitized['date'] = trim(strip_tags($postData['date'] ?? ''));
        $sanitized['time'] = trim(strip_tags($postData['time'] ?? ''));

        $sanitized['notes'] = trim(htmlspecialchars($postData['notes'] ?? '', ENT_QUOTES, 'UTF-8'));

        return $sanitized;
    }
}
