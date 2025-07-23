<?php

declare(strict_types=1);

namespace App\DataObjects;

use Carbon\Carbon;

final readonly class PassportDTO
{
    private ?string $passport_series;

    private ?string $passport_number;

    private ?string $passport_issue_date;

    private ?string $passport_unit_name;

    private ?string $passport_unit_code;

    private ?string $passport_birth_date;

    private ?string $passport_birth_place;

    private ?string $passport_address;

    public function __construct(array $data)
    {
        $this->passport_series = data_get($data, 'identity_document_series');
        $this->passport_number = data_get($data, 'identity_document_number');
        $this->passport_issue_date = data_get($data, 'identity_document_issue_date');
        $this->passport_unit_name = data_get($data, 'identity_document_authority_name');
        $this->passport_unit_code = data_get($data, 'identity_document_authority_code');
        $this->passport_birth_date = data_get($data, 'birthdate');
        $this->passport_birth_place = data_get($data, 'passport_birth_place');
        $this->passport_address = data_get($data, 'passport_address');
    }

    public function toArray(): array
    {
        return [
            'passport_series' => $this->cleanNumber($this->passport_series),
            'passport_number' => $this->cleanNumber($this->passport_number),
            'passport_issue_date' => $this->toDate($this->passport_issue_date),
            'passport_unit_name' => $this->passport_unit_name,
            'passport_unit_code' => $this->passport_unit_code,
            'passport_birth_date' => $this->toDate($this->passport_birth_date),
            'passport_birth_place' => $this->passport_birth_place,
            'passport_address' => $this->passport_address,
        ];
    }

    /**
     * @return array|string|string[]|null
     */
    private function cleanNumber(?string $number): array|string|null
    {
        return preg_replace('/\D/', '', (string) $number);
    }

    private function toDate(?string $date): ?string
    {
        return $date === null || $date === '' || $date === '0' ? null : Carbon::parse($date)->toDateString();
    }
}
