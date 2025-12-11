<?php

if (!function_exists('get_site_colors')) {
    /**
     * Get site colors as CSS variables
     *
     * @return string
     */
    function get_site_colors()
    {
        $colors = [
            'primary' => \App\Models\Setting::get('site_primary_color', '#22C55E'),
            'secondary' => \App\Models\Setting::get('site_secondary_color', '#F59E0B'),
            'accent' => \App\Models\Setting::get('site_accent_color', '#10B981'),
        ];

        return "
            <style>
                :root {
                    --color-primary: {$colors['primary']};
                    --color-secondary: {$colors['secondary']};
                    --color-accent: {$colors['accent']};
                }
                
                .text-primary { color: {$colors['primary']}; }
                .bg-primary { background-color: {$colors['primary']}; }
                .border-primary { border-color: {$colors['primary']}; }
                
                .text-secondary { color: {$colors['secondary']}; }
                .bg-secondary { background-color: {$colors['secondary']}; }
                .border-secondary { border-color: {$colors['secondary']}; }
                
                .text-accent { color: {$colors['accent']}; }
                .bg-accent { background-color: {$colors['accent']}; }
                .border-accent { border-color: {$colors['accent']}; }
                
                .btn-primary {
                    background-color: {$colors['primary']};
                    border-color: {$colors['primary']};
                }
                
                .btn-primary:hover {
                    background-color: " . adjustBrightness($colors['primary'], -0.1) . ";
                    border-color: " . adjustBrightness($colors['primary'], -0.1) . ";
                }
                
                .btn-secondary {
                    background-color: {$colors['secondary']};
                    border-color: {$colors['secondary']};
                }
                
                .btn-secondary:hover {
                    background-color: " . adjustBrightness($colors['secondary'], -0.1) . ";
                    border-color: " . adjustBrightness($colors['secondary'], -0.1) . ";
                }
            </style>
        ";
    }
}

if (!function_exists('adjustBrightness')) {
    /**
     * Adjust brightness of hex color
     *
     * @param string $hex
     * @param float $percent
     * @return string
     */
    function adjustBrightness($hex, $percent)
    {
        // Remove # if present
        $hex = str_replace('#', '', $hex);
        
        // Convert hex to RGB
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        // Adjust each RGB value
        $r = max(0, min(255, $r + ($r * $percent)));
        $g = max(0, min(255, $g + ($g * $percent)));
        $b = max(0, min(255, $b + ($b * $percent)));
        
        // Convert back to hex
        return '#' . str_pad(dechex(round($r)), 2, '0', STR_PAD_LEFT) . 
               str_pad(dechex(round($g)), 2, '0', STR_PAD_LEFT) . 
               str_pad(dechex(round($b)), 2, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('get_setting')) {
    /**
     * Get setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function get_setting($key, $default = null)
    {
        return \App\Models\Setting::get($key, $default);
    }
}