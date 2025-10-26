<?php

namespace App\Services\FhirAdapter\Domain;

/**
 * Representa un HealthcareService en el dominio simple.
 */
class ServiceDetail
{
    public function __construct(
        public string $id,
        public string $name,
        // Referencias FHIR que el "Jefe de Orquesta" necesita resolver
        public string $providedByReference,
        public string $locationReference,
        // Campo actualizado para las especialidades
        public array $specialties,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->name,
            'especialidades' => $this->specialties,
            // Las referencias se mantienen internamente para el FhirService, pero el front solo ve el objeto resuelto.
        ];
    }
}
