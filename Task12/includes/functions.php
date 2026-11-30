<?php
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function validateBooking($data) {
    $errors = [];

    $name = trim($data['name'] ?? '');
    if ($name === '') {
        $errors['name'] = 'Введите имя';
    } elseif (!preg_match('/^[А-Яа-яЁёA-Za-z\s\-]{2,50}$/u', $name)) {
        $errors['name'] = 'Имя: только буквы, пробелы и дефисы, 2-50 символов';
    }

    $email = trim($data['email'] ?? '');
    if ($email === '') {
        $errors['email'] = 'Введите email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Некорректный email';
    }

    $phone = trim($data['phone'] ?? '');
    if ($phone === '') {
        $errors['phone'] = 'Введите телефон';
    } elseif (!preg_match('/^[\d\s\-\+\(\)]{10,20}$/', $phone)) {
        $errors['phone'] = 'Некорректный номер телефона';
    }

    $checkin = $data['checkin'] ?? '';
    $checkout = $data['checkout'] ?? '';
    if ($checkin === '' || $checkout === '') {
        $errors['dates'] = 'Выберите даты заезда и выезда';
    } elseif ($checkin >= $checkout) {
        $errors['dates'] = 'Дата выезда должна быть позже даты заезда';
    }

    $room = $data['room'] ?? '';
    if (!in_array($room, ['standard', 'lux', 'suite'], true)) {
        $errors['room'] = 'Выберите тип номера';
    }

    $guests = (int)($data['guests'] ?? 0);
    if ($guests < 1 || $guests > 4) {
        $errors['guests'] = 'Количество гостей: от 1 до 4';
    }

    return $errors;
}

function roomName($key) {
    $names = ['standard' => 'Стандарт', 'lux' => 'Люкс', 'suite' => 'Президентский'];
    return $names[$key] ?? $key;
}