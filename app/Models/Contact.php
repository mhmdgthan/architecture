<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contact_infos';
    
    protected $fillable = [
        'section_title',
        'section_description', 
        'contact_title',
        'email',
        'phone',
        'address',
        'response_time'
    ];

    public static function getSettings()
    {
        return self::first() ?: new self([
            'section_title' => 'Let\'s Build Something Remarkable',
            'section_description' => 'Have a project in mind? We\'d love to hear about it. Reach out for collaborations, inquiries, or just to say hello.',
            'contact_title' => 'Get in Touch',
            'email' => 'hello@yourstudio.com',
            'phone' => '+62 838-9630-0585',
            'address' => 'Jln. Raya Pagerageung, Tasikmalaya, ST 12345',
            'response_time' => 'We aim to reply within 24 business hours.'
        ]);
    }
}