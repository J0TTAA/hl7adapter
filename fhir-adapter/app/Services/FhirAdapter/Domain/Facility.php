<?php

namespace App\Services\FhirAdapter\Domain;

/**
 * Representa un Facility (Organización o Ubicación) en el dominio simple.
 */
class Facility
{
    public function __construct(
        public string $id,
        public string $name,
        public ?array $address = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?array $position = null,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->name,
            'direccion' => $this->address,
        ];
    }
}
