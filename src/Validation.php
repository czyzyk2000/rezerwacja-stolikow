<?php


namespace App;

use DateTime;

class Validation
{
    private const ALLOWED_TIMES = [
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

    /**
     * * @param array $data
     * @return array Tablica błędów 
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Imię i nazwisko jest wymagane.';
        } elseif (strlen($data['name']) < 3) {
            $errors['name'] = 'Imię i nazwisko musi mieć co najmniej 3 znaki.';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Adres e-mail jest wymagany.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Proszę podać poprawny adres e-mail.';
        }

        if (empty($data['phone'])) {
            $errors['phone'] = 'Numer telefonu jest wymagany.';
        } elseif (!preg_match('/^[0-9]{9,15}$/', $data['phone'])) {
            $errors['phone'] = 'Proszę podać poprawny numer telefonu (9-15 cyfr).';
        }

        if (empty($data['guests'])) {
            $errors['guests'] = 'Liczba gości jest wymagana.';
        } elseif (!is_numeric($data['guests']) || (int)$data['guests'] <= 0) {
            $errors['guests'] = 'Liczba gości musi być liczbą dodatnią.';
        }

        if (empty($data['date'])) {
            $errors['date'] = 'Data jest wymagana.';
        } elseif (!$this->isValidDate($data['date'])) {
            $errors['date'] = 'Proszę podać poprawną datę w formacie RRRR-MM-DD.';
        }

        if (empty($data['time'])) {
            $errors['time'] = 'Godzina jest wymagana.';
        } elseif (!in_array($data['time'], self::ALLOWED_TIMES)) {
            $errors['time'] = 'Proszę wybrać poprawną, dostępną godzinę.';
        }

        return $errors;
    }

    private function isValidDate(string $date, string $format = 'Y-m-d'): bool
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}
