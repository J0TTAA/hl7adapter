<?php

namespace App\Services;

use App\Services\FhirAdapter\Contracts\FhirReaderInterface;
use App\Services\FhirAdapter\Domain\ServiceDetail;

/**
 * Servicio para manejar especialidades médicas
 */
class SpecialtyService
{
    public function __construct(
        protected FhirReaderInterface $fhirReader,
        protected SpecialtyNormalizer $normalizer
    ) {}
    
    /**
     * Extrae todas las especialidades únicas de los HealthcareService
     */
    public function getUniqueSpecialties(): array
    {
        $bundle = $this->fhirReader->getHealthcareServices();
        
        if (!$bundle || !isset($bundle['entry'])) {
            return [];
        }
        
        $specialties = [];
        
        foreach ($bundle['entry'] as $entry) {
            if (!isset($entry['resource']) || $entry['resource']['resourceType'] !== 'HealthcareService') {
                continue;
            }
            
            $service = $entry['resource'];
            $serviceSpecialties = $this->extractSpecialtiesFromService($service);
            
            foreach ($serviceSpecialties as $specialty) {
                $normalized = $this->normalizer->normalize($specialty);
                if (!empty($normalized) && !in_array($normalized, $specialties)) {
                    $specialties[] = $normalized;
                }
            }
        }
        
        sort($specialties);
        return $specialties;
    }
    
    /**
     * Busca servicios de salud por especialidad normalizada
     */
    public function searchServicesBySpecialty(string $specialty): array
    {
        $normalizedSpecialty = $this->normalizer->normalize($specialty);
        $bundle = $this->fhirReader->getHealthcareServices();
        
        if (!$bundle || !isset($bundle['entry'])) {
            return [];
        }
        
        $matchingServices = [];
        
        foreach ($bundle['entry'] as $entry) {
            if (!isset($entry['resource']) || $entry['resource']['resourceType'] !== 'HealthcareService') {
                continue;
            }
            
            $service = $entry['resource'];
            $serviceSpecialties = $this->extractSpecialtiesFromService($service);
            
            foreach ($serviceSpecialties as $serviceSpecialty) {
                if ($this->normalizer->areEquivalent($serviceSpecialty, $normalizedSpecialty)) {
                    $matchingServices[] = $this->fhirReader->getServiceById($service['id']);
                    break; // Evitar duplicados
                }
            }
        }
        
        return array_filter($matchingServices); // Remover nulls
    }
    
    /**
     * Extrae las especialidades de un recurso HealthcareService
     */
    private function extractSpecialtiesFromService(array $service): array
    {
        $specialties = [];
        
        if (!isset($service['specialty'])) {
            return $specialties;
        }
        
        foreach ($service['specialty'] as $specialty) {
            if (isset($specialty['coding'][0]['display'])) {
                $specialties[] = $specialty['coding'][0]['display'];
            } elseif (isset($specialty['text'])) {
                $specialties[] = $specialty['text'];
            }
        }
        
        return $specialties;
    }
}
