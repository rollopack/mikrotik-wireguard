<?php

final class SensitiveDataRedactor
{
    private const SENSITIVE_FIELDS = ['password', 'private-key', 'preshared-key'];

    /**
     * Remove secret values from error text supplied by RouterOS or its bridge.
     */
    public static function redact(string $message, array $context): string
    {
        foreach (self::secretValues($context) as $secret) {
            $message = str_replace($secret, '[REDACTED]', $message);
        }

        return $message;
    }

    private static function secretValues(array $context): array
    {
        $values = [];
        foreach ($context as $field => $value) {
            if (in_array((string)$field, self::SENSITIVE_FIELDS, true)) {
                if (is_scalar($value) && (string)$value !== '') {
                    $values[] = (string)$value;
                }
                continue;
            }
            if (is_array($value)) {
                $values = array_merge($values, self::secretValues($value));
            }
        }

        return array_values(array_unique($values));
    }
}
