<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    protected $table = 'seo_pages';

    // Mass assignable fields
    protected $fillable = [
        'website_name',
        'website_domain',
        'url',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_robots',
        'meta_author',
        'google_site_verification',
        'social_title',
        'social_description',
        'social_image',
        'social_url',
        'status'
    ];
}
