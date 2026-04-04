<?php

namespace Storno\Laravel\DTOs;

class Client
{
    public function __construct(
        public string $name,
        public string $type = 'company', // 'company' | 'individual'
        public ?string $email = null,
        public ?string $address = null,
        public ?string $city = null,
        public ?string $county = null,
        public ?string $country = null,
        public ?string $postalCode = null,
        public ?string $phone = null,
        public ?string $cui = null,
        public ?string $vatCode = null,
        public ?bool $isVatPayer = null,
        public ?string $registrationNumber = null,
        public ?string $bankName = null,
        public ?string $bankAccount = null,
        public ?string $contactPerson = null,
        public ?string $notes = null,
    ) {}

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
