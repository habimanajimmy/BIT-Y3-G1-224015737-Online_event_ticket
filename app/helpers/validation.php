<?php
function validateRequired(array $data, array $fields): array
{
    $errors = [];
    foreach ($fields as $field => $label) {
        if (trim((string)($data[$field] ?? '')) === '') {
            $errors[$field] = "$label is required.";
        }
    }
    return $errors;
}

function validateEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
