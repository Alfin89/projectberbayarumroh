<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'value' => 'string',
    ];

    /**
     * Get a setting value by key.
     *
     * @param  string  $key
     * @param  mixed  $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return void
     */
    public static function set($key, $value)
    {
        // Ensure value is not null
        $value = $value ?? '';
        
        self::updateOrCreate(
            ['key' => $key], 
            ['value' => $value]
        );
    }

    /**
     * Get multiple settings by keys.
     *
     * @param  array  $keys
     * @return array
     */
    public static function getMultiple($keys)
    {
        $settings = self::whereIn('key', $keys)->get();
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting->key] = $setting->value;
        }
        
        // Fill missing keys with empty string
        foreach ($keys as $key) {
            if (!isset($result[$key])) {
                $result[$key] = '';
            }
        }
        
        return $result;
    }
}
