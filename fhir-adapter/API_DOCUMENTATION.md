# Documentación de API - FHIR Adapter

## Endpoints Implementados

### 1. Obtener Especialidades Únicas
**GET** `/api/specialties`

Obtiene todas las especialidades médicas únicas disponibles en el sistema FHIR.

**Respuesta:**
```json
{
    "success": true,
    "data": [
        "cardiologia",
        "dermatologia",
        "neurologia",
        "pediatria"
    ],
    "count": 4
}
```

### 2. Buscar Ubicaciones por Especialidad
**GET** `/api/search/especialidad/{especialidad}/ubicaciones`

Busca todas las ubicaciones que ofrecen servicios de una especialidad específica.

**Parámetros:**
- `especialidad`: Nombre de la especialidad (se normaliza automáticamente)

**Ejemplo:** `/api/search/especialidad/cardiología/ubicaciones`

**Respuesta:**
```json
{
    "success": true,
    "data": [
        {
            "id": "location-123",
            "name": "Hospital Central",
            "latitude": 40.7128,
            "longitude": -74.0060,
            "address": {
                "line": "123 Main St",
                "city": "New York",
                "state": "NY",
                "postalCode": "10001",
                "country": "US"
            }
        }
    ],
    "count": 1,
    "specialty": "cardiología"
}
```

### 3. Obtener Detalles de Ubicación
**GET** `/api/location/{id}`

Obtiene los detalles completos de una ubicación específica, incluyendo coordenadas.

**Parámetros:**
- `id`: ID de la ubicación

**Ejemplo:** `/api/location/location-123`

**Respuesta:**
```json
{
    "success": true,
    "data": {
        "id": "location-123",
        "name": "Hospital Central",
        "latitude": 40.7128,
        "longitude": -74.0060,
        "address": {
            "line": "123 Main St",
            "city": "New York",
            "state": "NY",
            "postalCode": "10001",
            "country": "US"
        }
    }
}
```

### 4. Obtener Servicio Completo (Existente)
**GET** `/api/services/{id}`

Obtiene un HealthcareService completo junto con su Organization y Location asociadas.

## Características Implementadas

### Normalización de Especialidades
- Convierte texto a minúsculas
- Remueve acentos y caracteres especiales
- Normaliza espacios múltiples
- Permite búsquedas flexibles (ej: "Cardiología" = "cardiologia")

### Parsing de Geolocalización
- Extrae coordenadas de latitud y longitud de recursos Location
- Maneja diferentes formatos de posición FHIR
- Devuelve coordenadas como números flotantes

### Filtrado Inteligente
- Busca servicios por especialidad normalizada
- Extrae ubicaciones asociadas a servicios
- Elimina duplicados automáticamente
- Maneja referencias FHIR correctamente

## Flujo de Búsqueda

1. **Normalización**: La especialidad de búsqueda se normaliza
2. **Filtrado**: Se buscan HealthcareService que contengan la especialidad
3. **Extracción**: Se extraen las referencias de Location de los servicios
4. **Resolución**: Se obtienen los detalles completos de cada Location
5. **Formateo**: Se devuelven las ubicaciones con coordenadas y datos completos

## Manejo de Errores

Todos los endpoints incluyen manejo de errores robusto:
- Respuestas consistentes con `success` y `message`
- Códigos HTTP apropiados (404, 500)
- Mensajes de error descriptivos en español
- Logging de excepciones para debugging


```

## Ejemplos de Uso

### Frontend JavaScript
```javascript
// Obtener especialidades
const response = await fetch('/api/specialties');
const { data: specialties } = await response.json();

// Buscar ubicaciones por especialidad
const locations = await fetch('/api/search/especialidad/cardiología/ubicaciones');
const { data: cardiologyLocations } = await locations.json();

// Obtener detalles de ubicación
const location = await fetch('/api/location/location-123');
const { data: locationDetails } = await location.json();
```

### cURL
```bash
# Obtener especialidades
curl -X GET http://localhost:8000/api/specialties

# Buscar ubicaciones
curl -X GET "http://localhost:8000/api/search/especialidad/cardiología/ubicaciones"

# Obtener ubicación específica
curl -X GET http://localhost:8000/api/location/location-123
```
