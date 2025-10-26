<?php

/**
 * Script de prueba para los nuevos endpoints del FHIR Adapter
 * 
 * Uso: php test_endpoints.php
 */

// Configuración
$baseUrl = 'http://localhost:8000/api';
$testSpecialty = 'cardiología';

echo "Probando endpoints del FHIR Adapter\n";
echo "=====================================\n\n";

/**
 * Función auxiliar para hacer peticiones HTTP
 */
function makeRequest($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

/**
 * Función para mostrar resultados
 */
function showResult($testName, $response) {
    echo "📋 $testName\n";
    echo "   Status: " . $response['code'] . "\n";
    
    if ($response['code'] === 200 && $response['body']['success']) {
        echo "   Exito\n";
        if (isset($response['body']['count'])) {
            echo "   Cantidad: " . $response['body']['count'] . "\n";
        }
        if (isset($response['body']['data']) && is_array($response['body']['data'])) {
            echo "   Datos: " . count($response['body']['data']) . " elementos\n";
        }
    } else {
        echo "   Error\n";
        if (isset($response['body']['message'])) {
            echo "   Mensaje: " . $response['body']['message'] . "\n";
        }
    }
    echo "\n";
}

// 1. Probar endpoint de especialidades
echo "1) Probando endpoint de especialidades...\n";
$response1 = makeRequest("$baseUrl/specialties");
showResult("GET /api/specialties", $response1);

// 2. Probar búsqueda de ubicaciones por especialidad
echo "2) Probando busqueda de ubicaciones...\n";
$encodedSpecialty = urlencode($testSpecialty);
$response2 = makeRequest("$baseUrl/search/especialidad/$encodedSpecialty/ubicaciones");
showResult("GET /api/search/especialidad/{especialidad}/ubicaciones", $response2);

// 3. Si hay ubicaciones, probar obtener detalles de la primera
if ($response2['code'] === 200 && 
    isset($response2['body']['data']) && 
    count($response2['body']['data']) > 0) {
    
    $firstLocation = $response2['body']['data'][0];
    $locationId = $firstLocation['id'];
    
    echo "3) Probando detalles de ubicacion...\n";
    $response3 = makeRequest("$baseUrl/location/$locationId");
    showResult("GET /api/location/{id}", $response3);
    
    // Mostrar detalles de la ubicación
    if ($response3['code'] === 200 && $response3['body']['success']) {
        $location = $response3['body']['data'];
        echo "   Ubicacion: " . $location['name'] . "\n";
        if ($location['latitude'] && $location['longitude']) {
            echo "   Coordenadas: " . $location['latitude'] . ", " . $location['longitude'] . "\n";
        }
        if ($location['address']) {
            echo "   Direccion: " . ($location['address']['line'] ?? 'N/A') . "\n";
        }
    }
} else {
    echo "3) No hay ubicaciones disponibles para probar detalles\n";
}

echo "\nResumen de pruebas completado\n";
echo "================================\n";

// Mostrar estadísticas
$totalTests = 3;
$successfulTests = 0;

if ($response1['code'] === 200) $successfulTests++;
if ($response2['code'] === 200) $successfulTests++;
if (isset($response3) && $response3['code'] === 200) $successfulTests++;

echo "Pruebas exitosas: $successfulTests/$totalTests\n";

if ($successfulTests === $totalTests) {
    echo "Todas las pruebas pasaron correctamente\n";
} else {
    echo "Algunas pruebas fallaron. Revisa la configuracion del servidor FHIR.\n";
}

echo "\nConsejos:\n";
echo "- Asegúrate de que el servidor Laravel esté ejecutándose (php artisan serve)\n";
echo "- Verifica que FHIR_BASE_URL esté configurado en .env\n";
echo "- Confirma que el servidor FHIR HAPI esté disponible\n";
