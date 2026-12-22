<?php

declare(strict_types=1);

namespace Models;

class ContactRepository
{
    public function __construct(
        private string $storagePath,
        private array $seedData = []
    ) {
    }

    public function findAll(): array
    {
        return $this->load();
    }

    public function findById(int $id): ?array
    {
        foreach ($this->load() as $contact) {
            if ($contact['id'] === $id) {
                return $contact;
            }
        }

        return null;
    }

    public function validate(array $input): array
    {
        $errors = [];
        $name = trim((string) ($input['name'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $phone = trim((string) ($input['phone'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        }

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Une adresse e-mail valide est obligatoire.';
        }

        if ($phone !== '' && strlen($phone) > 30) {
            $errors['phone'] = 'Le numero de telephone est trop long.';
        }

        return $errors;
    }

    public function create(array $input): array
    {
        $contacts = $this->load();
        $maxId = 0;

        foreach ($contacts as $contact) {
            if ($contact['id'] > $maxId) {
                $maxId = $contact['id'];
            }
        }

        $newContact = [
            'id' => $maxId + 1,
            'name' => trim((string) ($input['name'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'phone' => trim((string) ($input['phone'] ?? '')),
            'role' => trim((string) ($input['role'] ?? '')),
        ];

        $contacts[] = $newContact;
        $this->save($contacts);

        return $newContact;
    }

    public function delete(int $id): bool
    {
        $contacts = $this->load();
        $filtered = array_values(array_filter(
            $contacts,
            static fn (array $contact): bool => $contact['id'] !== $id
        ));

        if (count($filtered) === count($contacts)) {
            return false;
        }

        $this->save($filtered);

        return true;
    }

    private function load(): array
    {
        if (!is_file($this->storagePath)) {
            $this->save($this->seedData);

            return $this->seedData;
        }

        $raw = file_get_contents($this->storagePath);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function save(array $contacts): void
    {
        $directory = dirname($this->storagePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        file_put_contents(
            $this->storagePath,
            json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
