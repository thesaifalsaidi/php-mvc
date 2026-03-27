<?php

declare(strict_types=1);

namespace App\Helpers;

final class ValidationHelper
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, ?string $message = null): self
    {
        $value = $this->data[$field] ?? null;
        if ($value === null || (is_string($value) && trim($value) === '')) {
            $this->errors[$field] = $message ?? "{$field} is required.";
        }
        return $this;
    }

    public function email(string $field, ?string $message = null): self
    {
        $value = $this->data[$field] ?? '';
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? "{$field} must be a valid email address.";
        }
        return $this;
    }

    public function min(string $field, int $length, ?string $message = null): self
    {
        $value = $this->data[$field] ?? '';
        if (is_string($value) && strlen($value) < $length) {
            $this->errors[$field] = $message ?? "{$field} must be at least {$length} characters.";
        }
        return $this;
    }

    public function max(string $field, int $length, ?string $message = null): self
    {
        $value = $this->data[$field] ?? '';
        if (is_string($value) && strlen($value) > $length) {
            $this->errors[$field] = $message ?? "{$field} must not exceed {$length} characters.";
        }
        return $this;
    }

    public function confirmed(string $field, ?string $message = null): self
    {
        $value = $this->data[$field] ?? '';
        $confirmation = $this->data[$field . '_confirmation'] ?? '';
        if ($value !== $confirmation) {
            $this->errors[$field] = $message ?? "{$field} confirmation does not match.";
        }
        return $this;
    }

    public function numeric(string $field, ?string $message = null): self
    {
        $value = $this->data[$field] ?? '';
        if ($value !== '' && !is_numeric($value)) {
            $this->errors[$field] = $message ?? "{$field} must be a number.";
        }
        return $this;
    }

    public function in(string $field, array $allowed, ?string $message = null): self
    {
        $value = $this->data[$field] ?? '';
        if ($value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = $message ?? "{$field} must be one of: " . implode(', ', $allowed);
        }
        return $this;
    }

    public function fails(): bool
    {
        return count($this->errors) > 0;
    }

    public function passes(): bool
    {
        return count($this->errors) === 0;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return reset($this->errors) ?: null;
    }
}
