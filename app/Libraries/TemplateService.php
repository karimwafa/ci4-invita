<?php

namespace App\Libraries;

/**
 * Template Service - Updated to use Concept + Theme system
 */
class TemplateService
{
    /**
     * Get all available templates (legacy + new concepts)
     */
    public static function getAll(): array
    {
        $templates = [];
        
        // Add new concepts from TemplateConceptService
        $concepts = TemplateConceptService::getAll();
        foreach ($concepts as $key => $concept) {
            $templates[$key] = [
                'name' => $concept['name'],
                'description' => $concept['description'] ?? '',
                'category' => $concept['category'] ?? 'Other',
                'view' => $concept['view'],
                'thumbnail' => $concept['thumbnail'] ?? null,
                'archetype' => 'concept',
                'config' => []
            ];
        }
        
        // Keep legacy templates for backward compatibility
        $templates['theme_1'] = [
            'name' => 'Classic Stone (Legacy)',
            'view' => 'templates/theme_1',
            'archetype' => 'legacy',
            'config' => ['color' => 'stone']
        ];
        
        return $templates;
    }

    /**
     * Get config for a specific template
     */
    public static function getConfig(string $templateKey): array
    {
        // First check if it's a concept
        $concept = TemplateConceptService::get($templateKey);
        if ($concept) {
            return [
                'name' => $concept['name'],
                'view' => $concept['view'],
                'config' => $concept['features'] ?? [],
                'is_concept' => true
            ];
        }
        
        // Fallback to legacy templates
        $templates = self::getAll();
        return $templates[$templateKey] ?? [
            'name' => 'Default',
            'view' => 'concepts/modern/clean_simple',
            'config' => [],
            'is_concept' => true
        ];
    }
    
    /**
     * Get templates grouped by category
     */
    public static function getByCategory(): array
    {
        return TemplateConceptService::getByCategory();
    }
}
