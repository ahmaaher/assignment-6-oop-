<?php

namespace src;

class Validation {

    // Email validation
    public static function email(string $email, $existedEmails = []): mixed
    {
        if(in_array($email, $existedEmails)){
            return "This email is already exists.";
        }

        // !== false because if the email is valid it would return
        // the email value so it's not identical to (false) and result true.
        return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
    }

    // Password validation
    public static function password(
        string $password,
        int $minLength = 8,
    ) : bool {

        // Minimum length (default: 8)
        if (mb_strlen($password) < $minLength) {
            return false;
        }

        // At least one lowercase letter
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }

        // At least one uppercase letter
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }

        // At least one digit
        if (!preg_match('/\d/', $password)) {
            return false;
        }

        return true;
    }

    // Username validation (letters, numbers, underscores, dots, 3-20 characters)
    public static function username(
        string $username,
        int $min = 3,
        int $max = 20
    ) : bool {
        $pattern = sprintf('/^[a-zA-Z0-9._]{%d,%d}$/', $min, $max);
        return preg_match($pattern, $username);
    }

    // Name validation (letters, 3-50 characters)
    public static function name(
        string $name,
        int $min = 3,
        int $max = 50
    ) : bool {
        $pattern = sprintf('/^[A-Za-z ]{%d,%d}$/', $min, $max);
        return preg_match($pattern, $name);
    }
    
    // Phone validation (+20115762...)
    public static function phone(string $phone): bool
    {
        $cleaned = preg_replace('/[\s\-().]/', '', $phone);
        return preg_match('/^\+?[1-9]\d{6,14}$/', $cleaned);
    }

}