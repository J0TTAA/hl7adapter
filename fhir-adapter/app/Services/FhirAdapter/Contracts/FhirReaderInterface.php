<?php

namespace App\Services\FhirAdapter\Contracts;

use App\Services\FhirAdapter\Domain\Facility;
use App\Services\FhirAdapter\Domain\ServiceDetail;

/**
 * Define la interfaz para cualquier adaptador de solo lectura de FHIR.
 */
interface FhirReaderInterface
{
    /** Obtiene un Organization y lo mapea a Facility. */
    public function getFacilityById(string $fhirId): ?Facility;

    /** Obtiene un Location y lo mapea a Facility. */
    public function getLocationById(string $fhirId): ?Facility;

    /** Obtiene un HealthcareService y lo mapea a ServiceDetail. */
    public function getServiceById(string $fhirId): ?ServiceDetail;
    
    /** Obtiene un bundle de HealthcareService con filtros opcionales */
    public function getHealthcareServices(array $filters = []): ?array;
}
