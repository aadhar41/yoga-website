<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    /** @use HasFactory<Factory<WebsiteSetting>> */
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];
}
