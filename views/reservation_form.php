<?php
/**
 * @var array $errors 
 * @var string|null $successMessage 
 * @var array $inputData 
 */
?>
<!DOCTYPE html>
<html lang="pl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Zarezerwuj stolik w naszej restauracji online. Szybko, wygodnie i bezpiecznie.">
    <title>Rezerwacja Stolika | Nasza Restauracja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-serif { font-family: 'Playfair Display', serif; }

        .form-input {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .form-input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1);
            outline: none;
            transform: translateY(-1px);
        }
        .form-input.error {
            border-color: #ef4444;
            background-color: #fef2f2;
        }

        .time-slots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
            gap: 0.75rem;
        }
        .time-slot {
            padding: 1rem 0.75rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-size: 0.95rem;
            background: white;
        }
        .time-slot:hover:not(.disabled) {
            border-color: #d97706;
            background: #fffbeb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.15);
        }
        .time-slot.selected {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            color: white;
            border-color: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(217, 119, 6, 0.3);
        }
        .time-slot.disabled {
            background: #f9fafb;
            color: #9ca3af;
            border-color: #e5e7eb;
            cursor: not-allowed;
            opacity: 0.6;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner { animation: spin 1s linear infinite; }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-enter { animation: slideInDown 0.4s ease-out; }
    </style>
</head>

<body class="antialiased bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 min-h-screen">
    
    <div class="container mx-auto min-h-screen flex items-center justify-center p-4 py-8">
        <div class="max-w-6xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden md:flex">

            <!-- LEFT SIDE - Hero Section -->
            <div class="md:w-5/12 relative min-h-[350px] md:min-h-0 bg-gradient-to-br from-amber-600 to-orange-700">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&h=1200&fit=crop&q=80"
                    alt="Eleganckie wnętrze restauracji"
                    class="absolute h-full w-full object-cover opacity-40">

                <div class="absolute h-full w-full bg-gradient-to-t from-black/70 via-black/20 to-transparent p-8 sm:p-10 flex flex-col justify-between">
                    
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-amber-500 rounded-full flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                        </div>
                        <span class="text-white font-serif text-xl font-bold">Nasza Restauracja</span>
                    </div>

                    <!-- Main Content -->
                    <div>
                        <h2 class="font-serif text-4xl sm:text-5xl font-bold text-white leading-tight mb-4">
                            Zarezerwuj
                            <span class="text-amber-300">niezapomniane</span>
                            doświadczenie
                        </h2>
                        <p class="text-lg text-white/90 font-light">
                            Odkryj wyjątkowe smaki w eleganckiej atmosferze
                        </p>
                    </div>

                    <!-- Info Cards -->
                    <div class="space-y-4">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-amber-300 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-white/90 font-semibold text-sm">Godziny otwarcia</p>
                                    <p class="text-white/70 text-sm">Pon - Nd: 12:00 - 22:00</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-amber-300 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-white/90 font-semibold text-sm">Lokalizacja</p>
                                    <p class="text-white/70 text-sm">ul. Wirtualna 1, Warszawa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE - Form -->
            <div class="md:w-7/12 p-8 sm:p-12 bg-gradient-to-br from-white to-amber-50/30">

                <div class="mb-8">
                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2 font-serif">
                        Rezerwacja stolika
                    </h1>
                    <p class="text-gray-600 text-base">
                        Wypełnij poniższy formularz, aby zabezpieczyć swój stolik
                    </p>
                </div>

                <!-- Alert Messages -->
                <?php if ($successMessage): ?>
                    <div class="alert-enter bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-5 rounded-xl mb-6 shadow-lg" role="alert">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="font-bold text-green-900 text-lg">Rezerwacja potwierdzona!</p>
                                <p class="text-green-800 mt-1"><?= htmlspecialchars($successMessage) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($errors['general'])): ?>
                    <div class="alert-enter bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 p-5 rounded-xl mb-6 shadow-lg" role="alert">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="font-bold text-red-900 text-lg">Błąd rezerwacji</p>
                                <p class="text-red-800 mt-1"><?= htmlspecialchars($errors['general']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>


                <!-- Form -->
                <form action="index.php" method="POST" id="reservation-form" novalidate class="space-y-6">

                    <!-- Personal Information -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Name -->
                        <div class="space-y-2">
                            <label for="name" class="block text-sm font-semibold text-gray-700">
                                Imię i Nazwisko <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name"
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white <?php echo isset($errors['name']) ? 'error' : ''; ?>"
                                value="<?= htmlspecialchars($inputData['name'] ?? '') ?>"
                                placeholder="Jan Kowalski"
                                required>
                            <?php if (isset($errors['name'])): ?>
                                <p class="text-red-600 text-sm mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <?= htmlspecialchars($errors['name']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Guests -->
                        <div class="space-y-2">
                            <label for="guests" class="block text-sm font-semibold text-gray-700">
                                Liczba gości <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="guests" name="guests" min="1" max="12"
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white <?php echo isset($errors['guests']) ? 'error' : ''; ?>"
                                value="<?= htmlspecialchars($inputData['guests'] ?? '2') ?>"
                                placeholder="2"
                                required>
                            <?php if (isset($errors['guests'])): ?>
                                <p class="text-red-600 text-sm mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <?= htmlspecialchars($errors['guests']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-semibold text-gray-700">
                                Adres e-mail <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email"
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                                value="<?= htmlspecialchars($inputData['email'] ?? '') ?>"
                                placeholder="jan@example.com"
                                required>
                            <?php if (isset($errors['email'])): ?>
                                <p class="text-red-600 text-sm mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <?= htmlspecialchars($errors['email']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <!-- Phone -->
                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-semibold text-gray-700">
                                Telefon <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" id="phone" name="phone"
                                class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white <?php echo isset($errors['phone']) ? 'error' : ''; ?>"
                                value="<?= htmlspecialchars($inputData['phone'] ?? '') ?>"
                                placeholder="123456789"
                                required>
                            <?php if (isset($errors['phone'])): ?>
                                <p class="text-red-600 text-sm mt-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <?= htmlspecialchars($errors['phone']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Date Selection -->
                    <div class="space-y-2">
                        <label for="date" class="block text-sm font-semibold text-gray-700">
                            Data <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="date" name="date"
                            class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white <?php echo isset($errors['datetime']) ? 'error' : ''; ?>"
                            value="<?= htmlspecialchars($inputData['date'] ?? date('Y-m-d')) ?>"
                            min="<?= date('Y-m-d') ?>"
                            required>
                        <?php if (isset($errors['datetime'])): ?>
                            <p class="text-red-600 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <?= htmlspecialchars($errors['datetime']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Time Selection -->
                    <div class="space-y-3">
                        <label class="block text-sm font-semibold text-gray-700">
                            Wybierz godzinę <span class="text-red-500">*</span>
                        </label>
                        <div id="time-slots-container" class="time-slots-grid">
                            <div id="time-loader" class="col-span-full flex items-center justify-center py-8 text-gray-500">
                                <svg class="spinner w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Ładowanie dostępnych godzin...
                            </div>
                        </div>
                        <input type="hidden" id="time" name="time" value="<?= htmlspecialchars($inputData['time'] ?? '') ?>">
                        <?php if (isset($errors['time'])): ?>
                            <p class="text-red-600 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <?= htmlspecialchars($errors['time']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Notes -->
                    <div class="space-y-2">
                        <label for="notes" class="block text-sm font-semibold text-gray-700">
                            Dodatkowe informacje <span class="text-gray-400 font-normal">(opcjonalnie)</span>
                        </label>
                        <textarea id="notes" name="notes" rows="3"
                            class="form-input w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white resize-none"
                            placeholder="Np. alergie, preferencje dotyczące stolika..."><?= htmlspecialchars($inputData['notes'] ?? '') ?></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4 space-y-3">
                        <button type="submit" id="submit-button"
                            class="w-full bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold py-4 px-6 rounded-xl text-lg shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-amber-500 focus:ring-opacity-50 transition-all duration-300 ease-in-out transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-wait disabled:transform-none">
                            <span id="button-text">Zarezerwuj teraz</span>
                            <svg id="button-spinner" class="hidden spinner w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </button>

                        <!-- Admin Panel Button -->
                        <a href="admin.php" 
                           class="w-full inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Panel Administratora
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');
            const timeSlotsContainer = document.getElementById('time-slots-container');
            const timeLoader = document.getElementById('time-loader');
            const hiddenTimeInput = document.getElementById('time');
            const form = document.getElementById('reservation-form');
            const submitButton = document.getElementById('submit-button');
            const buttonText = document.getElementById('button-text');
            const buttonSpinner = document.getElementById('button-spinner');

            async function fetchTimeSlots(selectedDate) {
                timeLoader.classList.remove('hidden');
                timeSlotsContainer.innerHTML = '';
                timeSlotsContainer.appendChild(timeLoader);

                try {
                    const response = await fetch(`ajax_slots.php?date=${encodeURIComponent(selectedDate)}`);
                    
                    if (!response.ok) {
                        throw new Error('Network error');
                    }

                    const data = await response.json();
                    timeLoader.remove();

                    if (data.slots && data.slots.length > 0) {
                        data.slots.forEach(slot => {
                            const slotElement = createTimeSlot(slot);
                            timeSlotsContainer.appendChild(slotElement);
                        });
                    } else {
                        showNoSlotsMessage();
                    }

                } catch (error) {
                    console.error('Error fetching time slots:', error);
                    timeLoader.remove();
                    showErrorMessage();
                }
            }

            function createTimeSlot(slot) {
                const slotElement = document.createElement('div');
                slotElement.className = 'time-slot';
                slotElement.textContent = slot;
                slotElement.dataset.time = slot;

                if (slot === hiddenTimeInput.value) {
                    slotElement.classList.add('selected');
                }

                slotElement.addEventListener('click', () => selectTimeSlot(slotElement, slot));
                
                return slotElement;
            }

            function selectTimeSlot(element, slot) {
                const currentSelected = timeSlotsContainer.querySelector('.selected');
                if (currentSelected) {
                    currentSelected.classList.remove('selected');
                }
                element.classList.add('selected');
                hiddenTimeInput.value = slot;
            }

            function showNoSlotsMessage() {
                timeSlotsContainer.innerHTML = `
                    <div class="col-span-full text-center py-8">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-gray-600 font-medium">Brak dostępnych terminów</p>
                        <p class="text-gray-500 text-sm mt-1">Proszę wybrać inny dzień</p>
                    </div>
                `;
            }

            function showErrorMessage() {
                timeSlotsContainer.innerHTML = `
                    <div class="col-span-full text-center py-8">
                        <svg class="w-12 h-12 text-red-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <p class="text-red-600 font-medium">Nie udało się załadować godzin</p>
                        <p class="text-gray-500 text-sm mt-1">Spróbuj ponownie</p>
                    </div>
                `;
            }


            form.addEventListener('submit', function(e) {
                if (!hiddenTimeInput.value) {
                    e.preventDefault();
                    alert('Proszę wybrać godzinę rezerwacji');
                    return;
                }

                submitButton.disabled = true;
                buttonText.textContent = 'Przetwarzanie...';
                buttonSpinner.classList.remove('hidden');
            });

            dateInput.addEventListener('change', () => {
                hiddenTimeInput.value = '';
                fetchTimeSlots(dateInput.value);
            });

            const initialDate = dateInput.value || dateInput.getAttribute('min');
            if (!dateInput.value) {
                dateInput.value = initialDate;
            }
            fetchTimeSlots(initialDate);
        });
    </script>

</body>

</html>