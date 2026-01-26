<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    protected $fillable = [
        'section_title', 'section_description', 'contact_title',
        'email', 'phone', 'address', 'response_time'
    ];
    
    public static function getSettings()
    {
        return self::first() ?? new self();
    }
}
