<?php
/**
 * Request Validation Helper
 */

declare(strict_types=1);

namespace EnriKlassroom\Core;

class Validator
{
    private array $data = [];
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    private function scalarString(string $field): ?string
    {
        $val = $this->data[$field] ?? null;
        if ($val === null) {
            return '';
        }
        if (is_array($val) || is_object($val)) {
            return null;
        }
        return (string)$val;
    }

    public function required(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $val = $this->scalarString($field);

        if ($val === null || trim($val) === '') {
            $this->addError($field, "{$label} is required.");
        }
        return $this;
    }

    public function email(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $val = $this->scalarString($field);

        if ($val === null || (trim($val) !== '' && !filter_var(trim($val), FILTER_VALIDATE_EMAIL))) {
            $this->addError($field, "{$label} must be a valid email address.");
        }
        return $this;
    }

    public function min(string $field, int $min, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $val = $this->scalarString($field);

        if ($val === null || mb_strlen($val) < $min) {
            $this->addError($field, "{$label} must be at least {$min} characters.");
        }
        return $this;
    }

    public function max(string $field, int $max, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $val = $this->scalarString($field);

        if ($val === null || mb_strlen($val) > $max) {
            $this->addError($field, "{$label} cannot exceed {$max} characters.");
        }
        return $this;
    }

    public function matches(string $field, string $matchField, string $label = '', string $matchLabel = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $matchLabel = $matchLabel ?: ucfirst(str_replace('_', ' ', $matchField));

        $val1 = $this->scalarString($field);
        $val2 = $this->scalarString($matchField);

        if ($val1 === null || $val2 === null || $val1 !== $val2) {
            $this->addError($field, "{$label} does not match {$matchLabel}.");
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $val = $this->data[$field] ?? null;

        if (is_array($val) || is_object($val) || ($val !== null && !in_array($val, $allowed, true))) {
            $this->addError($field, "The selected {$label} is invalid.");
        }
        return $this;
    }

    public function integer(string $field, string $label = ''): self
    {
        $label = $label ?: ucfirst(str_replace('_', ' ', $field));
        $val = $this->data[$field] ?? null;

        if (is_array($val) || is_object($val) || ($val !== null && filter_var($val, FILTER_VALIDATE_INT) === false)) {
            $this->addError($field, "{$label} must be an integer.");
        }
        return $this;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function first(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }
}

