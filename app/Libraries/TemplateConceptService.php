<?php

namespace App\Libraries;

/**
 * Template Concept Service - Manages 50 distinct template concepts
 */
class TemplateConceptService
{
    private static array $concepts = [
        // ===== MODERN (10) =====
        'clean_simple' => ['name' => 'Clean & Simple', 'category' => 'Modern', 'view' => 'concepts/modern/clean_simple', 'description' => 'Ultra minimal design with large typography', 'thumbnail' => '/assets/images/templates/clean_simple.jpg'],
        'geometric' => ['name' => 'Geometric', 'category' => 'Modern', 'view' => 'concepts/modern/geometric', 'description' => 'Bold geometric shapes and angular layouts', 'thumbnail' => '/assets/images/templates/geometric.jpg'],
        'split_screen' => ['name' => 'Split Screen', 'category' => 'Modern', 'view' => 'concepts/modern/split_screen', 'description' => 'Elegant horizontal split layout', 'thumbnail' => '/assets/images/templates/split_screen.jpg'],
        'parallax' => ['name' => 'Parallax Story', 'category' => 'Modern', 'view' => 'concepts/modern/parallax', 'description' => 'Immersive parallax scrolling experience', 'thumbnail' => '/assets/images/templates/parallax.jpg'],
        'asymmetric' => ['name' => 'Asymmetric', 'category' => 'Modern', 'view' => 'concepts/modern/asymmetric', 'description' => 'Creative offset grid layout', 'thumbnail' => '/assets/images/templates/asymmetric.jpg'],
        'vertical_scroll' => ['name' => 'Vertical Scroll', 'category' => 'Modern', 'view' => 'concepts/modern/vertical_scroll', 'description' => 'Single column storytelling', 'thumbnail' => '/assets/images/templates/vertical_scroll.jpg'],
        'card_stack' => ['name' => 'Card Stack', 'category' => 'Modern', 'view' => 'concepts/modern/card_stack', 'description' => 'Stacked card sections with depth', 'thumbnail' => '/assets/images/templates/card_stack.jpg'],
        'timeline_modern' => ['name' => 'Timeline', 'category' => 'Modern', 'view' => 'concepts/modern/timeline_modern', 'description' => 'Sleek timeline-based layout', 'thumbnail' => '/assets/images/templates/timeline_modern.jpg'],
        'photo_centric' => ['name' => 'Photo Centric', 'category' => 'Modern', 'view' => 'concepts/modern/photo_centric', 'description' => 'Large photos with overlay text', 'thumbnail' => '/assets/images/templates/photo_centric.jpg'],
        'motion_text' => ['name' => 'Motion Text', 'category' => 'Modern', 'view' => 'concepts/modern/motion_text', 'description' => 'Animated typography focus', 'thumbnail' => '/assets/images/templates/motion_text.jpg'],
        'neon_gradient' => ['name' => 'Neon Gradient', 'category' => 'Modern', 'view' => 'concepts/modern/neon_gradient', 'description' => 'Vibrant gradient colors', 'thumbnail' => '/assets/images/templates/neon_gradient.jpg'],

        // ===== CLASSIC (8) =====
        'royal' => ['name' => 'Royal Elegance', 'category' => 'Classic', 'view' => 'concepts/classic/royal', 'description' => 'Ornate borders with gold accents', 'thumbnail' => '/assets/images/templates/royal.jpg'],
        'vintage' => ['name' => 'Vintage Romance', 'category' => 'Classic', 'view' => 'concepts/classic/vintage', 'description' => 'Aged textures and sepia tones', 'thumbnail' => '/assets/images/templates/vintage.jpg'],
        'art_deco' => ['name' => 'Art Deco', 'category' => 'Classic', 'view' => 'concepts/classic/art_deco', 'description' => '1920s geometric luxury', 'thumbnail' => '/assets/images/templates/art_deco.jpg'],
        'calligraphy' => ['name' => 'Calligraphy', 'category' => 'Classic', 'view' => 'concepts/classic/calligraphy', 'description' => 'Script font focused design', 'thumbnail' => '/assets/images/templates/calligraphy.jpg'],
        'monogram' => ['name' => 'Monogram', 'category' => 'Classic', 'view' => 'concepts/classic/monogram', 'description' => 'Large couple initials focus', 'thumbnail' => '/assets/images/templates/monogram.jpg'],
        'letterpress' => ['name' => 'Letterpress', 'category' => 'Classic', 'view' => 'concepts/classic/letterpress', 'description' => 'Traditional formal style', 'thumbnail' => '/assets/images/templates/letterpress.jpg'],
        'gatsby' => ['name' => 'Great Gatsby', 'category' => 'Classic', 'view' => 'concepts/classic/gatsby', 'description' => 'Roaring twenties luxe', 'thumbnail' => '/assets/images/templates/gatsby.jpg'],
        'victorian' => ['name' => 'Victorian', 'category' => 'Classic', 'view' => 'concepts/classic/victorian', 'description' => 'Ornate formal elegance', 'thumbnail' => '/assets/images/templates/victorian.jpg'],

        // ===== FLORAL (8) =====
        'watercolor_bloom' => ['name' => 'Watercolor Bloom', 'category' => 'Floral', 'view' => 'concepts/floral/watercolor_bloom', 'description' => 'Soft watercolor flower corners', 'thumbnail' => '/assets/images/templates/watercolor_bloom.jpg'],
        'eucalyptus' => ['name' => 'Eucalyptus', 'category' => 'Floral', 'view' => 'concepts/floral/eucalyptus', 'description' => 'Greenery focused design', 'thumbnail' => '/assets/images/templates/eucalyptus.jpg'],
        'cherry_blossom' => ['name' => 'Cherry Blossom', 'category' => 'Floral', 'view' => 'concepts/floral/cherry_blossom', 'description' => 'Sakura spring theme', 'thumbnail' => '/assets/images/templates/cherry_blossom.jpg'],
        'falling_petals' => ['name' => 'Falling Petals', 'category' => 'Floral', 'view' => 'concepts/floral/falling_petals', 'description' => 'Animated floating petals', 'thumbnail' => '/assets/images/templates/falling_petals.jpg'],
        'botanical_wreath' => ['name' => 'Botanical Wreath', 'category' => 'Floral', 'view' => 'concepts/floral/botanical_wreath', 'description' => 'Leaf wreath frame design', 'thumbnail' => '/assets/images/templates/botanical_wreath.jpg'],
        'lavender_fields' => ['name' => 'Lavender Fields', 'category' => 'Floral', 'view' => 'concepts/floral/lavender_fields', 'description' => 'Soft purple lavender theme', 'thumbnail' => '/assets/images/templates/lavender_fields.jpg'],
        'rose_garden' => ['name' => 'Rose Garden', 'category' => 'Floral', 'view' => 'concepts/floral/rose_garden', 'description' => 'Romantic rose patterns', 'thumbnail' => '/assets/images/templates/rose_garden.jpg'],
        'sunflower' => ['name' => 'Sunflower', 'category' => 'Floral', 'view' => 'concepts/floral/sunflower', 'description' => 'Cheerful bright sunflowers', 'thumbnail' => '/assets/images/templates/sunflower.jpg'],

        // ===== RUSTIC (8) =====
        'barn_wood' => ['name' => 'Rustic Barn', 'category' => 'Rustic', 'view' => 'concepts/rustic/barn_wood', 'description' => 'Wood textures and kraft paper', 'thumbnail' => '/assets/images/templates/barn_wood.jpg'],
        'beach' => ['name' => 'Beach Coastal', 'category' => 'Rustic', 'view' => 'concepts/rustic/beach', 'description' => 'Coastal ocean theme', 'thumbnail' => '/assets/images/templates/beach.jpg'],
        'forest' => ['name' => 'Enchanted Forest', 'category' => 'Rustic', 'view' => 'concepts/rustic/forest', 'description' => 'Woodland magical theme', 'thumbnail' => '/assets/images/templates/forest.jpg'],
        'boho' => ['name' => 'Bohemian', 'category' => 'Rustic', 'view' => 'concepts/rustic/boho', 'description' => 'Free-spirited boho style', 'thumbnail' => '/assets/images/templates/boho.jpg'],
        'vineyard' => ['name' => 'Vineyard', 'category' => 'Rustic', 'view' => 'concepts/rustic/vineyard', 'description' => 'Wine country elegance', 'thumbnail' => '/assets/images/templates/vineyard.jpg'],
        'ocean_waves' => ['name' => 'Ocean Waves', 'category' => 'Rustic', 'view' => 'concepts/rustic/ocean_waves', 'description' => 'Animated wave design', 'thumbnail' => '/assets/images/templates/ocean_waves.jpg'],
        'summer_sunset' => ['name' => 'Summer Sunset', 'category' => 'Rustic', 'view' => 'concepts/rustic/summer_sunset', 'description' => 'Vibrant sunset colors', 'thumbnail' => '/assets/images/templates/summer_sunset.jpg'],

        // ===== CULTURAL (7) =====
        'javanese' => ['name' => 'Javanese Batik', 'category' => 'Cultural', 'view' => 'concepts/cultural/javanese', 'description' => 'Traditional batik patterns', 'thumbnail' => '/assets/images/templates/javanese.jpg'],
        'islamic' => ['name' => 'Islamic', 'category' => 'Cultural', 'view' => 'concepts/cultural/islamic', 'description' => 'Geometric Islamic art', 'thumbnail' => '/assets/images/templates/islamic.jpg'],
        'chinese' => ['name' => 'Chinese', 'category' => 'Cultural', 'view' => 'concepts/cultural/chinese', 'description' => 'Traditional Chinese red', 'thumbnail' => '/assets/images/templates/chinese.jpg'],
        'indian' => ['name' => 'Indian', 'category' => 'Cultural', 'view' => 'concepts/cultural/indian', 'description' => 'Hindu mandala patterns', 'thumbnail' => '/assets/images/templates/indian.jpg'],
        'thai' => ['name' => 'Thai', 'category' => 'Cultural', 'view' => 'concepts/cultural/thai', 'description' => 'Traditional Thai elegance', 'thumbnail' => '/assets/images/templates/thai.jpg'],
        'balinese' => ['name' => 'Balinese', 'category' => 'Cultural', 'view' => 'concepts/cultural/balinese', 'description' => 'Balinese Hindu traditional', 'thumbnail' => '/assets/images/templates/balinese.jpg'],

        // ===== CREATIVE (10) =====
        'polaroid' => ['name' => 'Polaroid', 'category' => 'Creative', 'view' => 'concepts/creative/polaroid', 'description' => 'Scattered polaroid photos', 'thumbnail' => '/assets/images/templates/polaroid.jpg'],
        'newspaper' => ['name' => 'Newspaper', 'category' => 'Creative', 'view' => 'concepts/creative/newspaper', 'description' => 'Editorial newspaper layout', 'thumbnail' => '/assets/images/templates/newspaper.jpg'],
        'passport' => ['name' => 'Passport', 'category' => 'Creative', 'view' => 'concepts/creative/passport', 'description' => 'Travel passport theme', 'thumbnail' => '/assets/images/templates/passport.jpg'],
        'storybook' => ['name' => 'Storybook', 'category' => 'Creative', 'view' => 'concepts/creative/storybook', 'description' => 'Fairytale book pages', 'thumbnail' => '/assets/images/templates/storybook.jpg'],
        'comic' => ['name' => 'Comic', 'category' => 'Creative', 'view' => 'concepts/creative/comic', 'description' => 'Comic strip panels', 'thumbnail' => '/assets/images/templates/comic.jpg'],
        'scifi' => ['name' => 'Sci-Fi', 'category' => 'Creative', 'view' => 'concepts/creative/scifi', 'description' => 'Futuristic digital theme', 'thumbnail' => '/assets/images/templates/scifi.jpg'],
        'gallery_frames' => ['name' => 'Gallery Frames', 'category' => 'Creative', 'view' => 'concepts/creative/gallery_frames', 'description' => 'Photo frame exhibition', 'thumbnail' => '/assets/images/templates/gallery_frames.jpg'],
        'starry_night' => ['name' => 'Starry Night', 'category' => 'Creative', 'view' => 'concepts/creative/starry_night', 'description' => 'Celestial night sky', 'thumbnail' => '/assets/images/templates/starry_night.jpg'],
        'medieval' => ['name' => 'Medieval', 'category' => 'Creative', 'view' => 'concepts/creative/medieval', 'description' => 'Fantasy royal decree', 'thumbnail' => '/assets/images/templates/medieval.jpg'],
        'terminal' => ['name' => 'Developer Terminal', 'category' => 'Creative', 'view' => 'concepts/creative/terminal', 'description' => 'Code editor style', 'thumbnail' => '/assets/images/templates/terminal.jpg'],
    ];

    public static function getAll(): array
    {
        return self::$concepts;
    }

    public static function get(string $key): ?array
    {
        return self::$concepts[$key] ?? null;
    }

    public static function getByCategory(): array
    {
        $grouped = [];
        foreach (self::$concepts as $key => $concept) {
            $category = $concept['category'];
            if (!isset($grouped[$category])) {
                $grouped[$category] = [];
            }
            $grouped[$category][$key] = $concept;
        }
        return $grouped;
    }

    public static function getCategoryList(): array
    {
        return ['Modern', 'Classic', 'Floral', 'Rustic', 'Cultural', 'Creative'];
    }
}
