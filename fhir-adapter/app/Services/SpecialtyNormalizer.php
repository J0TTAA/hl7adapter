<?php

namespace App\Services;

/**
 * Servicio para normalizar especialidades médicas
 */
class SpecialtyNormalizer
{
    /**
     * Normaliza una especialidad médica para comparación
     */
    public function normalize(string $specialty): string
    {
        // Convertir a minúsculas
        $normalized = strtolower(trim($specialty));

        // Remover acentos y caracteres especiales
        $normalized = $this->removeAccents($normalized);

        // Remover caracteres no alfanuméricos excepto espacios
        $normalized = preg_replace('/[^a-z0-9\s]/', '', $normalized);

        // Normalizar espacios múltiples
        $normalized = preg_replace('/\s+/', ' ', $normalized);

        return trim($normalized);
    }

    /**
     * Remueve acentos y caracteres especiales
     */
    private function removeAccents(string $text): string
    {
        $accents = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
            'â' => 'a', 'ê' => 'e', 'î' => 'i', 'ô' => 'o', 'û' => 'u',
            'ã' => 'a', 'ẽ' => 'e', 'ĩ' => 'i', 'õ' => 'o', 'ũ' => 'u',
            'ñ' => 'n', 'ç' => 'c'
        ];

        return strtr($text, $accents);
    }

    /**
     * Verifica si dos especialidades son equivalentes después de normalización
     */
    public function areEquivalent(string $specialty1, string $specialty2): bool
    {
        return $this->normalize($specialty1) === $this->normalize($specialty2);
    }
}
