<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class PostgresArrayCast implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?array
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '{}') {
            return [];
        }

        if ($value[0] !== '{' || substr($value, -1) !== '}') {
            return [$value];
        }

        return $this->parseElements(substr($value, 1, -1));
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        if ($value === null) {
            return '{}';
        }

        $value = is_array($value) ? $value : [$value];

        $elements = array_map(fn (string $element) => $this->quote($element), $value);

        return '{'.implode(',', $elements).'}';
    }

    private function quote(string $value): string
    {
        if (preg_match('/[,"{} \\\\\\n\\r\\t]/', $value)) {
            return '"'.addcslashes($value, '"\\').'"';
        }

        return $value;
    }

    private function parseElements(string $value): array
    {
        $elements = [];
        $length = strlen($value);
        $i = 0;

        while ($i < $length) {
            if ($value[$i] === ' ' || $value[$i] === ',') {
                $i++;

                continue;
            }

            if ($value[$i] === '"') {
                $i++;
                $element = '';

                while ($i < $length) {
                    if ($value[$i] === '\\' && $i + 1 < $length) {
                        $element .= $value[$i + 1];
                        $i += 2;

                        continue;
                    }

                    if ($value[$i] === '"') {
                        $i++;
                        break;
                    }

                    $element .= $value[$i];
                    $i++;
                }

                $elements[] = $element;

                continue;
            }

            $element = '';

            while ($i < $length && $value[$i] !== ',') {
                $element .= $value[$i];
                $i++;
            }

            $elements[] = $element;
        }

        return $elements;
    }
}
