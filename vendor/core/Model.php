<?php

namespace core;

// Bütün modellərin ana sinfi
abstract class Model
{

    // Formadan gələn məlumatlar (yalnız $attributes-da adı olan sahələr götürülür)
    public array $attributes = [];
    // Yoxlama (validasiya) zamanı tapılan səhvlər: ['sahə' => ['mesaj', ...]]
    public array $errors = [];
    // Yoxlama qaydaları, məsələn:
    // ['required' => ['email', 'password'], 'email' => ['email'], 'min' => [['password', 6]], 'max' => [['username', 50]]]
    public array $rules = [];
    // Sahələrin adları (səhv mesajlarında göstərmək üçün): ['email' => 'Email']
    public array $labels = [];

    // Model yaradılanda bazaya qoşuluruq
    public function __construct()
    {
        Db::getInstance();
    }

    // Formadan gələn məlumatı $attributes-a yazır (artıq sahələr atılır, kənar boşluqlar silinir)
    public function load(array $data): void
    {
        foreach ($this->attributes as $name => $value) {
            if (isset($data[$name])) {
                $this->attributes[$name] = \is_string($data[$name]) ? trim($data[$name]) : $data[$name];
            }
        }
    }

    // $rules qaydalarına görə $attributes-ı yoxlayır; səhv yoxdursa true qaytarır
    public function validate(): bool
    {
        $this->errors = [];
        foreach ($this->rules as $rule => $fields) {
            foreach ($fields as $field) {
                // min/max qaydalarında sahə [ad, rəqəm] şəklindədir
                $param = null;
                if (is_array($field)) {
                    [$field, $param] = $field;
                }
                $value = (string) ($this->attributes[$field] ?? '');
                $label = $this->labels[$field] ?? $field;

                switch ($rule) {
                    case 'required':
                        if ($value === '') $this->addError($field, "\"{$label}\" sahəsi boş ola bilməz");
                        break;
                    case 'email':
                        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) $this->addError($field, "\"{$label}\" düzgün email deyil");
                        break;
                    case 'min':
                        if ($value !== '' && mb_strlen($value) < $param) $this->addError($field, "\"{$label}\" ən azı {$param} simvol olmalıdır");
                        break;
                    case 'max':
                        if (mb_strlen($value) > $param) $this->addError($field, "\"{$label}\" ən çox {$param} simvol ola bilər");
                        break;
                    case 'numeric':
                        if ($value !== '' && !is_numeric($value)) $this->addError($field, "\"{$label}\" rəqəm olmalıdır");
                        break;
                }
            }
        }
        return !$this->errors;
    }

    // Sahəyə səhv mesajı əlavə edir
    public function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    // Bütün səhvləri bir siyahıda qaytarır (sessiyaya yazmaq üçün)
    public function getErrors(): array
    {
        $list = [];
        foreach ($this->errors as $messages) {
            foreach ($messages as $message) {
                $list[] = $message;
            }
        }
        return $list;
    }
}
