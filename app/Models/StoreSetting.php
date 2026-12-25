<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getVal($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function setVal($key, $value)
    {
        $setting = static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::updateSyncVersion();
        return $setting;
    }

    public static function updateSyncVersion()
    {
        $v = (string) round(microtime(true) * 1000);
        static::updateOrCreate(['key' => 'sync_version'], ['value' => $v]);
        return $v;
    }

    public static function getSyncVersion()
    {
        return static::getVal('sync_version', '1000000000');
    }
}
