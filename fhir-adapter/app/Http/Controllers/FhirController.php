<?php

namespace App\Http\Controllers;

use App\Services\FhirService;
use App\Services\SpecialtyService;
use App\Services\LocationSearchService;
use Illuminate\Http\JsonResponse;

class FhirController extends Controller
{
    /**
     * Inyectamos los servicios en el controlador.
     */
    public function __construct(
        protected FhirService $fhirService,
        protected SpecialtyService $specialtyService,
        protected LocationSearchService $locationSearchService
    ) {}

    /**
     * GET /api/services/{id}
     * Obtiene un HealthcareService completo junto con sus Organization y Location.
     */
    public function showFullService(string $id): JsonResponse
    {
        $data = $this->fhirService->getFullServiceDetail($id);

        if (!$data) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        // El resultado ya está limpio y listo para el frontend
        return response()->json($data);
    }
    
    /**
     * GET /api/specialties
     * Obtiene todas las especialidades únicas disponibles
     */
    public function getSpecialties(): JsonResponse
    {
        try {
            $specialties = $this->specialtyService->getUniqueSpecialties();
            return response()->json([
                'success' => true,
                'data' => $specialties,
                'count' => count($specialties)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener especialidades: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET /api/search/especialidad/{especialidad}/ubicaciones
     * Busca ubicaciones asociadas a una especialidad
     */
    public function searchLocationsBySpecialty(string $especialidad): JsonResponse
    {
        try {
            $locations = $this->locationSearchService->searchLocationsBySpecialty($especialidad);
            
            return response()->json([
                'success' => true,
                'data' => $locations,
                'count' => count($locations),
                'specialty' => $especialidad
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar ubicaciones: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET /api/location/{id}
     * Obtiene detalles de una ubicación específica
     */
    public function getLocationDetails(string $id): JsonResponse
    {
        try {
            $location = $this->locationSearchService->getLocationDetails($id);
            
            if (!$location) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ubicación no encontrada'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'data' => $location
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener ubicación: ' . $e->getMessage()
            ], 500);
        }
    }
}
