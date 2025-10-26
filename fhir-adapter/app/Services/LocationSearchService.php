<?php

namespace App\Services;

use App\Services\FhirAdapter\Contracts\FhirReaderInterface;
use App\Services\FhirAdapter\Domain\Facility;

/**
 * Servicio para búsqueda de ubicaciones por especialidad
 */
class LocationSearchService
{
    public function __construct(
        protected FhirReaderInterface $fhirReader,
        protected SpecialtyService $specialtyService,
        protected SpecialtyNormalizer $normalizer
    ) {}
    
    /**
     * Busca ubicaciones asociadas a una especialidad
     */
    public function searchLocationsBySpecialty(string $specialty): array
    {
        $services = $this->specialtyService->searchServicesBySpecialty($specialty);
        $locations = [];
        
        foreach ($services as $service) {
            if (empty($service->locationReference)) {
                continue;
            }
            
            // Extraer ID de la referencia (formato: Location/ID)
            $locationId = $this->extractLocationId($service->locationReference);
            if (!$locationId) {
                continue;
            }
            
            $location = $this->fhirReader->getLocationById($locationId);
            if ($location) {
                $locations[] = $this->formatLocationForResponse($location);
            }
        }
        
        // Remover duplicados basado en ID
        $uniqueLocations = [];
        $seenIds = [];
        
        foreach ($locations as $location) {
            if (!in_array($location['id'], $seenIds)) {
                $uniqueLocations[] = $location;
                $seenIds[] = $location['id'];
            }
        }
        
        return $uniqueLocations;
    }
    
    /**
     * Obtiene detalles de una ubicación específica
     */
    public function getLocationDetails(string $locationId): ?array
    {
        $location = $this->fhirReader->getLocationById($locationId);
        
        if (!$location) {
            return null;
        }
        
        return $this->formatLocationForResponse($location);
    }
    
    /**
     * Extrae el ID de una referencia FHIR
     */
    private function extractLocationId(string $reference): ?string
    {
        if (strpos($reference, 'Location/') === 0) {
            return substr($reference, 9); // Remover "Location/"
        }
        
        return null;
    }
    
    /**
     * Formatea una ubicación para la respuesta
     */
    private function formatLocationForResponse(Facility $location): array
    {
        $response = [
            'id' => $location->id,
            'name' => $location->name,
            'latitude' => null,
            'longitude' => null,
            'address' => $location->address ?? null,
        ];
        
        // Parsear coordenadas si están disponibles
        if (isset($location->position)) {
            $coordinates = $this->parseCoordinates($location->position);
            if ($coordinates) {
                $response['latitude'] = $coordinates['latitude'];
                $response['longitude'] = $coordinates['longitude'];
            }
        }
        
        return $response;
    }
    
    /**
     * Parsea coordenadas de la posición FHIR
     */
    private function parseCoordinates(array $position): ?array
    {
        if (!isset($position['longitude']) || !isset($position['latitude'])) {
            return null;
        }
        
        return [
            'latitude' => (float) $position['latitude'],
            'longitude' => (float) $position['longitude']
        ];
    }
}
