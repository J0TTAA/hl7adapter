<?php

namespace App\Services\FhirAdapter\Mappers;

use App\Services\FhirAdapter\Domain\Facility;

/**
 * Mapea recursos FHIR Organization o Location a Facility (Dominio).
 */
class OrganizationMapper
{
    public function fromFhir(array $fhirResource): Facility
    {
        $id = $fhirResource['id'] ?? '';
        $name = $fhirResource['name'] ?? 'N/A';

        // Lógica para manejar la estructura de dirección FHIR
        $address = null;
        if (isset($fhirResource['address'][0])) {
            $fhirAddress = $fhirResource['address'][0];
            $address = [
                'line' => $fhirAddress['line'][0] ?? 'Sin dirección',
                'city' => $fhirAddress['city'] ?? 'N/A',
                'state' => $fhirAddress['state'] ?? 'N/A',
                'postalCode' => $fhirAddress['postalCode'] ?? null,
                'country' => $fhirAddress['country'] ?? null,
            ];
        }

        // Extraer teléfono
        $phone = null;
        if (isset($fhirResource['telecom'])) {
            foreach ($fhirResource['telecom'] as $telecom) {
                if (($telecom['system'] ?? '') === 'phone') {
                    $phone = $telecom['value'] ?? null;
                    break;
                }
            }
        }

        // Extraer email
        $email = null;
        if (isset($fhirResource['telecom'])) {
            foreach ($fhirResource['telecom'] as $telecom) {
                if (($telecom['system'] ?? '') === 'email') {
                    $email = $telecom['value'] ?? null;
                    break;
                }
            }
        }

        // Extraer posición (coordenadas) para Location
        $position = null;
        if (isset($fhirResource['position'])) {
            $position = [
                'latitude' => $fhirResource['position']['latitude'] ?? null,
                'longitude' => $fhirResource['position']['longitude'] ?? null,
            ];
        }

        return new Facility(
            id: $id,
            name: $name,
            address: $address,
            phone: $phone,
            email: $email,
            position: $position,
        );
    }
}
