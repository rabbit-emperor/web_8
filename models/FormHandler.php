<?php
class FormHandler {
    public function validate(array $data): array {
        $errors = [];
        
        // Перевірка порожніх полів (Лаб 7)
        if (empty($data['name']) || empty($data['price']) || empty($data['contact_email'])) {
            $errors[] = "Заповніть всі обов'язкові поля";
        }

        // Перевірка ціни
        if (!is_numeric($data['price']) || $data['price'] < 0) {
            $errors[] = "Ціна має бути коректним числом";
        }

        // Перевірка Email (Лаб 7)
        if (!empty($data['contact_email']) && !filter_var($data['contact_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Невірний формат E-mail";
        }

        return $errors;
    }
}