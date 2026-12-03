<?php

declare(strict_types=1);

final class StoreGroupRequest
{
    public function __construct(private readonly array $input)
    {
    }

    /** @return array{name: string, course: int, specialty: string} */
    public function validated(): array
    {
        $name = trim((string) ($this->input['name'] ?? ''));
        $specialty = trim((string) ($this->input['specialty'] ?? ''));
        $course = filter_var($this->input['course'] ?? null, FILTER_VALIDATE_INT);
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Название группы обязательно.';
        } elseif (function_exists('mb_strlen') ? mb_strlen($name) > 50 : strlen($name) > 50) {
            $errors['name'] = 'Название группы не должно превышать 50 символов.';
        }
        if ($course === false || $course < 1 || $course > 6) {
            $errors['course'] = 'Курс должен быть целым числом от 1 до 6.';
        }
        if ($specialty === '') {
            $errors['specialty'] = 'Специальность обязательна.';
        }

        if ($errors !== []) {
            throw new InvalidArgumentException(json_encode($errors, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        }

        return ['name' => $name, 'course' => $course, 'specialty' => $specialty];
    }
}
