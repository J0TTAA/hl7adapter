# Diagrama de Flujo - FHIR Adapter

## Arquitectura del Sistema

```mermaid
graph TB
    A[Cliente Frontend] --> B[FhirController]
    B --> C[SpecialtyService]
    B --> D[LocationSearchService]
    B --> E[FhirService]
    
    C --> F[SpecialtyNormalizer]
    C --> G[HapiFhirReader]
    D --> C
    D --> G
    E --> G
    
    G --> H[Servidor FHIR HAPI]
    
    subgraph "Servicios"
        C
        D
        E
        F
    end
    
    subgraph "Adaptadores"
        G
        I[ServiceMapper]
        J[OrganizationMapper]
    end
    
    G --> I
    G --> J
```

## Flujo de Búsqueda de Ubicaciones por Especialidad

```mermaid
sequenceDiagram
    participant C as Cliente
    participant FC as FhirController
    participant LS as LocationSearchService
    participant SS as SpecialtyService
    participant SN as SpecialtyNormalizer
    participant HR as HapiFhirReader
    participant FHIR as Servidor FHIR

    C->>FC: GET /api/search/especialidad/{especialidad}/ubicaciones
    FC->>LS: searchLocationsBySpecialty(especialidad)
    LS->>SS: searchServicesBySpecialty(especialidad)
    SS->>SN: normalize(especialidad)
    SN-->>SS: especialidad_normalizada
    SS->>HR: getHealthcareServices()
    HR->>FHIR: GET HealthcareService
    FHIR-->>HR: Bundle de HealthcareService
    HR-->>SS: Array de servicios
    SS->>SS: Filtrar por especialidad normalizada
    SS-->>LS: Servicios filtrados
    LS->>HR: getLocationById() para cada servicio
    HR->>FHIR: GET Location/{id}
    FHIR-->>HR: Recurso Location
    HR-->>LS: Facility con coordenadas
    LS->>LS: Formatear respuesta
    LS-->>FC: Array de ubicaciones
    FC-->>C: JSON con ubicaciones y coordenadas
```

## Flujo de Extracción de Especialidades Únicas

```mermaid
sequenceDiagram
    participant C as Cliente
    participant FC as FhirController
    participant SS as SpecialtyService
    participant HR as HapiFhirReader
    participant FHIR as Servidor FHIR

    C->>FC: GET /api/specialties
    FC->>SS: getUniqueSpecialties()
    SS->>HR: getHealthcareServices()
    HR->>FHIR: GET HealthcareService
    FHIR-->>HR: Bundle de HealthcareService
    HR-->>SS: Array de servicios
    SS->>SS: Extraer especialidades de cada servicio
    SS->>SS: Normalizar especialidades
    SS->>SS: Eliminar duplicados
    SS-->>FC: Array de especialidades únicas
    FC-->>C: JSON con especialidades
```

## Componentes Implementados

### 1. SpecialtyNormalizer
- Normaliza especialidades médicas
- Remueve acentos y caracteres especiales
- Permite búsquedas flexibles

### 2. SpecialtyService
- Extrae especialidades únicas
- Busca servicios por especialidad
- Maneja la lógica de filtrado

### 3. LocationSearchService
- Busca ubicaciones por especialidad
- Obtiene detalles de ubicaciones
- Parsea coordenadas geográficas

### 4. FhirController
- Endpoints REST
- Manejo de errores
- Respuestas JSON estructuradas

### 5. HapiFhirReader (Extendido)
- Obtiene bundles de HealthcareService
- Filtros por especialidad
- Manejo de errores HTTP

## Endpoints Implementados

1. **GET /api/specialties** - Especialidades únicas
2. **GET /api/search/especialidad/{especialidad}/ubicaciones** - Búsqueda de ubicaciones
3. **GET /api/location/{id}** - Detalles de ubicación
4. **GET /api/services/{id}** - Servicio completo (existente)

## Características Técnicas

- **Normalización**: Búsquedas flexibles de especialidades
- **Parsing**: Extracción de coordenadas geográficas
- **Filtrado**: Búsqueda inteligente por especialidad
- **Deduplicación**: Eliminación automática de duplicados
- **Manejo de Errores**: Respuestas consistentes y descriptivas
