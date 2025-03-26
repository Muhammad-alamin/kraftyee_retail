<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HomePageSeo extends Model
{
    protected $fillable = [
        'mainpage_seo_title',
        'mainpage_seo_keywords',
        'mainpage_seo_description',
        'welcome_text', // Add 'welcome_text' to the fillable array

    ];
}
