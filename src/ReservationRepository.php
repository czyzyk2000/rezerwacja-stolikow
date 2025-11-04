<?php
namespace App;

use PDO;
use DateTime;
use PDOException;

class ReservationRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAvailableTable(DateTime $dateTime, int $guests, int $reservationDurationHours): ?int
    {
        $reservationStart = $dateTime->format('Y-m-d H:i:s');
        $reservationEnd = (clone $dateTime)->modify('+' . $reservationDurationHours . ' hours')->format('Y-m-d H:i:s');

        $sql = "
            SELECT t.id
            FROM tables t
            WHERE t.capacity >= :guests
            AND t.id NOT IN (
                -- Znajdź wszystkie stoliki, które mają kolizję czasową
                SELECT r.table_id
                FROM reservations r
                WHERE 
                -- Logika sprawdzania kolizji:
                -- Nowa rezerwacja (S) kończy się po rozpoczęciu istniejącej (r)
                -- ORAZ
                -- Nowa rezerwacja (S) zaczyna się przed zakończeniem istniejącej (r)
                (r.reservation_time < :end_time AND r.reservation_end_time > :start_time)
            )
            ORDER BY t.capacity ASC -- Wybierz najmniejszy pasujący stolik
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'guests' => $guests,
            'start_time' => $reservationStart,
            'end_time' => $reservationEnd
        ]);

        $result = $stmt->fetchColumn();
        return $result ? (int)$result : null;
    }

    public function create(
        string $name,
        string $email,
        string $phone,
        int $guests,
        DateTime $reservationTime,
        int $tableId,
        ?string $notes,
        int $reservationDurationHours
    ): bool {
        $sql = "
            INSERT INTO reservations 
                (table_id, customer_name, customer_email, customer_phone, guests, reservation_time, reservation_end_time, notes)
            VALUES 
                (:table_id, :name, :email, :phone, :guests, :reservation_time, :reservation_end_time, :notes)
        ";

        try {
            $stmt = $this->db->prepare($sql);

            $startTimeStr = $reservationTime->format('Y-m-d H:i:s');
            $endTimeStr = (clone $reservationTime)
                ->modify('+' . $reservationDurationHours . ' hours')
                ->format('Y-m-d H:i:s');

            return $stmt->execute([
                'table_id' => $tableId,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'guests' => $guests,
                'reservation_time' => $startTimeStr,
                'reservation_end_time' => $endTimeStr,
                'notes' => $notes
            ]);
        } catch (PDOException $e) {
            error_log('Błąd tworzenia rezerwacji: ' . $e->getMessage());
            return false;
        }
    }

    public function getFullyBookedSlots(DateTime $date): array
    {
        $allSlots = [
            '12:00', '13:00', '14:00', '15:00', '16:00',
            '17:00', '18:00', '19:00', '20:00', '21:00'
        ];
        
        $fullyBookedSlots = [];
        $totalTables = $this->getTotalTablesCount();
        
        foreach ($allSlots as $slot) {
            $slotDateTime = clone $date;
            $timeParts = explode(':', $slot);
            $slotDateTime->setTime((int)$timeParts[0], (int)$timeParts[1], 0);
            
            $availableTable = $this->isAnyTableAvailableForSlot($slotDateTime, 2);
            
            if (!$availableTable) {
                $fullyBookedSlots[] = $slot;
            }
        }
        
        return $fullyBookedSlots;
    }
    
    /**
     * @param DateTime 
     * @param int 
     * @return bool 
     */
    private function isAnyTableAvailableForSlot(DateTime $startTime, int $durationHours): bool
    {
        $endTime = (clone $startTime)->modify('+' . $durationHours . ' hours');
        
        $sql = "
            SELECT t.id
            FROM tables t
            WHERE t.id NOT IN (
                -- Znajdź wszystkie stoliki, które mają kolizję czasową
                SELECT r.table_id
                FROM reservations r
                WHERE 
                    -- Logika sprawdzania kolizji:
                    -- Nowa rezerwacja kończy się po rozpoczęciu istniejącej
                    -- ORAZ
                    -- Nowa rezerwacja zaczyna się przed zakończeniem istniejącej
                    (r.reservation_time < :end_time AND r.reservation_end_time > :start_time)
            )
            LIMIT 1
        ";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'start_time' => $startTime->format('Y-m-d H:i:s'),
                'end_time' => $endTime->format('Y-m-d H:i:s')
            ]);
            
            $result = $stmt->fetchColumn();
            return $result !== false;
        } catch (PDOException $e) {
            error_log('Błąd sprawdzania dostępności stolika: ' . $e->getMessage());
            return false;
        }
    }
    
    private function getTotalTablesCount(): int
    {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM tables");
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log('Błąd pobierania liczby stolików: ' . $e->getMessage());
            return 0;
        }
    }
    

    private function getOccupiedTablesCount(DateTime $checkTime): int
    {
        $sql = "
            SELECT COUNT(DISTINCT r.table_id) as occupied_count
            FROM reservations r
            WHERE r.reservation_time <= :check_time
            AND r.reservation_end_time > :check_time
        ";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['check_time' => $checkTime->format('Y-m-d H:i:s')]);
            $result = $stmt->fetch();
            return (int)($result['occupied_count'] ?? 0);
        } catch (PDOException $e) {
            error_log('Błąd pobierania zajętych stolików: ' . $e->getMessage());
            return 0;
        }
    }
}
