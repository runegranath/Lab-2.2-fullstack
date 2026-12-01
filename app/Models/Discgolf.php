<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discgolf extends Model
{
    // Tabellnamnet som modellen representerar
    protected $table = 'discgolf';

    // Tillåtna fält som får fyllas i via API:et (mass assignment)
    protected $fillable = [
        'name',
        'speed',
        'in_bag',
    ];
}
