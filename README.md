# System Rezerwacji Restauracji

System rezerwacji stolików restauracyjnych zbudowany w czystym PHP 8.1 z konteneryzacją Docker.

## 🏗️ Architektura

- **Warstwa prezentacji**: Pliki `public/` obsługujące żądania HTTP
- **Warstwa logiki biznesowej**: `src/ReservationService.php` - orkiestracja procesów rezerwacji
- **Warstwa dostępu do danych**: `src/ReservationRepository.php` - operacje na bazie danych
- **Warstwa walidacji**: `src/Validation.php` - reguły biznesowe
- **Konfiguracja**: `config/config.php` - ustawienia środowiska

## 🚀 Szybki start

### Wymagania
- Docker i Docker Compose
- Composer (dla dewelopmentu lokalnego)

### Uruchomienie

```bash
# Klonuj repozytorium
git clone <repository-url>
cd system-rezerwacji-restauracji

# Uruchom aplikację w Dockerze
docker-compose up -d

# Aplikacja dostępna pod http://localhost:8000
```

### Baza danych

System automatycznie tworzy strukturę bazy danych przy pierwszym uruchomieniu:
- **MySQL 8.0** w kontenerze Docker
- **Automatyczna migracja** z pliku `setup.sql`
- **Panel administracyjny** dostępny pod `public/admin.php`

## 📋 Funkcjonalności

### Dla klientów
- **Intuicyjny formularz rezerwacji** z walidacją w czasie rzeczywistym
- **Sprawdzanie dostępności stolików** na wybraną datę i godzinę
- **Potwierdzenie rezerwacji** z komunikatem zwrotnym
- **Wzorzec PRG** (Post-Redirect-Get) dla uniknięcia ponownego wysłania formularza

### Dla administracji
- **Panel zarządzania rezerwacjami** z pełnym CRUD
- **Przeglądanie rezerwacji** z filtrowaniem po dacie
- **Zarządzanie stolikami** (pojemność, nazwy)
- **Interfejs AJAX** do sprawdzania wolnych terminów

### Logika biznesowa
- **Konflikty rezerwacji** - system blokuje podwójne rezerwacje tego samego stolika
- **Godziny otwarcia** 12:00-22:00 (konfigurowalne)
- **Czas trwania rezerwacji** - 2 godziny (konfigurowalne)
- **Walidacja danych** - email, telefon, liczba gości vs pojemność stolika

## 🛠️ Technologie

- **PHP 8.1** z Apache
- **MySQL 8.0** 
- **Docker & Docker Compose**
- **PSR-4 Autoloading**
- **PDO** dla bezpiecznego dostępu do bazy
- **Czyste PHP** bez frameworków

### Środowisko deweloperskie

```bash
# Instalacja zależności
composer install

# Konfiguracja lokalna (opcjonalnie)
# Edytuj config/config.php dla lokalnej bazy danych
```

