<?php

namespace App\Services;

use App\Services\FhirAdapter\Contracts\FhirReaderInterface;
use App\Services\FhirAdapter\Domain\Facility;
use App\Services\FhirAdapter\Domain\ServiceDetail;

/**
 * Servicio principal que orquesta las llamadas a FHIR
 */
class FhirService
{
    public function __construct(
        protected FhirReaderInterface $fhirReader
    ) {}
    
    /**
     * Obtiene un HealthcareService completo con sus datos relacionados
     */
    public function getFullServiceDetail(string $serviceId): ?array
    {
        $service = $this->fhirReader->getServiceById($serviceId);
        
        if (!$service) {
            return null;
        }
        
        $result = [
            'service' => $service->toArray(),
            'organization' => null,
            'location' => null
        ];
        
        // Obtener Organization si existe la referencia
        if (!empty($service->providedByReference)) {
            $orgId = $this->extractResourceId($service->providedByReference);
            if ($orgId) {
                $organization = $this->fhirReader->getFacilityById($orgId);
                if ($organization) {
                    $result['organization'] = $this->formatFacilityForResponse($organization);
                }
            }
        }
        
        // Obtener Location si existe la referencia
        if (!empty($service->locationReference)) {
            $locationId = $this->extractResourceId($service->locationReference);
            if ($locationId) {
                $location = $this->fhirReader->getLocationById($locationId);
                if ($location) {
                    $result['location'] = $this->formatFacilityForResponse($location);
                }
            }
        }
        
        return $result;
    }
    
    /**
     * Extrae el ID de una referencia FHIR
     */
    private function extractResourceId(string $reference): ?string
    {
        if (strpos($reference, '/') !== false) {
            return substr($reference, strrpos($reference, '/') + 1);
        }
        
        return $reference;
    }
    
    /**
     * Formatea una Facility para la respuesta
     */
    private function formatFacilityForResponse(Facility $facility): array
    {
        return [
            'id' => $facility->id,
            'name' => $facility->name,
            'address' => $facility->address ?? null,
            'phone' => $facility->phone ?? null,
            'email' => $facility->email ?? null,
        ];
    }
}
