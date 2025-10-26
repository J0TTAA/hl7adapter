<?php

namespace App\Services\FhirAdapter\Mappers;

use App\Services\FhirAdapter\Domain\ServiceDetail;

/**
 * Mapea el recurso FHIR HealthcareService a ServiceDetail (Dominio),
 * incluyendo la lógica para las especialidades.
 */
class ServiceMapper
{
    public function fromFhir(array $fhirService): ServiceDetail
    {
        // 1. Resolver Referencias
        $providedByRef = $fhirService['providedBy']['reference'] ?? '';
        // La ubicación es un array en FHIR, tomamos la primera
        $locationRef = $fhirService['location'][0]['reference'] ?? '';

        // 2. Extraer y simplificar el array de especialidades.
        $specialties = [];
        foreach ($fhirService['specialty'] ?? [] as $entry) {
            // Preferimos el 'display' del coding, sino usamos 'text'.
            if (isset($entry['coding'][0]['display'])) {
                $specialties[] = $entry['coding'][0]['display'];
            } elseif (isset($entry['text'])) {
                $specialties[] = $entry['text'];
            }
        }

        return new ServiceDetail(
            id: $fhirService['id'] ?? '',
            name: $fhirService['name'] ?? 'Servicio Desconocido',
            providedByReference: $providedByRef,
            locationReference: $locationRef,
            specialties: $specialties,
        );
    }
}
