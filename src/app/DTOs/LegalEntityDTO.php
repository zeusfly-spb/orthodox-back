<?php

declare(strict_types=1);

namespace App\DTOs;

use Str;

final readonly class LegalEntityDTO
{
    private ?string $name;

    private ?string $full_name;

    private ?string $opf_short;

    private ?string $inn;

    private ?string $ogrn;

    private ?string $okpo;

    private ?string $kpp;

    private ?string $legal_address;

    private ?string $phone;

    private ?string $email;

    public function __construct(array $data)
    {
        $this->name = data_get($data, 'shortName');
        $this->full_name = data_get($data, 'fullName');
        $this->opf_short = data_get($data, 'organizationForm.shortName');
        $this->inn = data_get($data, 'inn');
        $this->ogrn = data_get($data, 'ogrn');
        $this->okpo = data_get($data, 'okpo');
        $this->kpp = data_get($data, 'kpp');
        $this->legal_address = data_get($data, 'address.fullAddress');
        $this->phone = data_get($data, 'phone');
        $this->email = data_get($data, 'email');
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'full_name' => $this->full_name,
            'opf_short' => $this->opf_short ?? Str::upper($this->opf_short),
            'inn' => $this->inn,
            'ogrn' => $this->ogrn,
            'okpo' => $this->okpo,
            'kpp' => $this->kpp,
            'legal_address' => $this->legal_address,
            'real_address' => $this->legal_address,
            'phone' => $this->formatPhone($this->phone),
            'email' => $this->email !== null && $this->email !== '' && $this->email !== '0' ? Str::lower($this->email) : null,
        ];
    }

    private function formatPhone(?string $phone): ?string
    {
        return $phone !== null && $phone !== '' && $phone !== '0' ? preg_replace('/\D/', '', $phone) : null;
    }
}
