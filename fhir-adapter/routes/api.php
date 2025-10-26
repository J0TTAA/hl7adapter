<?php

use App\Http\Controllers\FhirController;
use Illuminate\Support\Facades\Route;

// ... (otras rutas)

//  RUTAS DEL MICROSERVICIO FHIR
Route::get('/services/{id}', [FhirController::class, 'showFullService']);
// Esta ruta obtiene un HealthcareService completo junto con su Organization y Location asociadas.

//  NUEVAS RUTAS PARA ESPECIALIDADES Y UBICACIONES
Route::get('/specialties', [FhirController::class, 'getSpecialties']);
// Obtiene todas las especialidades únicas disponibles

Route::get('/search/especialidad/{especialidad}/ubicaciones', [FhirController::class, 'searchLocationsBySpecialty']);
// Busca ubicaciones asociadas a una especialidad específica

Route::get('/location/{id}', [FhirController::class, 'getLocationDetails']);
// Obtiene detalles de una ubicación específica incluyendo coordenadas

// ... (otras rutas)

