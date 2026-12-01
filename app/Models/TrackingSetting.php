<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'logo',
        'favicon',
        'ga4_measurement_id',
        'gtm_container_id',
        'google_verification',
        'bing_verification',
        'meta_pixel_id',
        'google_ads_conversion_id',
        'header_scripts',
        'body_scripts',
        'footer_scripts',
    ];
}
