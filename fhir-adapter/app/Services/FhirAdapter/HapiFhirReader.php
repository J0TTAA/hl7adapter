<?php

namespace App\Services\FhirAdapter;

use App\Services\FhirAdapter\Contracts\FhirReaderInterface;
use App\Services\FhirAdapter\Domain\Facility;
use App\Services\FhirAdapter\Domain\ServiceDetail;
use App\Services\FhirAdapter\Mappers\OrganizationMapper;
use App\Services\FhirAdapter\Mappers\ServiceMapper;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

/**
 * Implementación del lector que usa Guzzle para comunicarse con el servidor HAPI FHIR.
 */
class HapiFhirReader implements FhirReaderInterface
{
    protected Client $httpClient;

    public function __construct(
        protected OrganizationMapper $organizationMapper,
        protected ServiceMapper $serviceMapper
    ) {
        // Asegúrate de definir FHIR_BASE_URL en tu .env (ej: http://localhost:8080/fhir/)
        $this->httpClient = new Client([
            'base_uri' => env('FHIR_BASE_URL', 'http://localhost:8080/fhir/'),
            'headers' => ['Accept' => 'application/fhir+json'],
            'timeout' => 5.0,
        ]);
    }

    /**
     * Función de ayuda para realizar la solicitud GET y manejar el 404.
     */
    protected function fetchData(string $path): ?array
    {
        try {
            $response = $this->httpClient->get($path);
            return json_decode($response->getBody()->getContents(), true);
        } catch (ClientException $e) {
            // Manejamos códigos de cliente (ej. 404 Not Found) devolviendo null
            if ($e->getResponse() && $e->getResponse()->getStatusCode() === 404) {
                return null;
            }
            // Para otros errores, puedes lanzar o loguear
            throw $e;
        }
    }

    public function getFacilityById(string $fhirId): ?Facility
    {
        $data = $this->fetchData("Organization/{$fhirId}");
        return $data ? $this->organizationMapper->fromFhir($data) : null;
    }

    public function getLocationById(string $fhirId): ?Facility
    {
        $data = $this->fetchData("Location/{$fhirId}");
        // Usa el mismo mapper porque la estructura de dirección es similar
        return $data ? $this->organizationMapper->fromFhir($data) : null;
    }

    public function getServiceById(string $fhirId): ?ServiceDetail
    {
        $data = $this->fetchData("HealthcareService/{$fhirId}");
        return $data ? $this->serviceMapper->fromFhir($data) : null;
    }
    
    public function getHealthcareServices(array $filters = []): ?array
    {
        $queryParams = [];
        
        // Construir parámetros de consulta basados en filtros
        if (!empty($filters['specialty'])) {
            $queryParams['specialty'] = $filters['specialty'];
        }
        
        $queryString = !empty($queryParams) ? '?' . http_build_query($queryParams) : '';
        $path = "HealthcareService{$queryString}";
        
        $data = $this->fetchData($path);
        return $data;
    }
}
