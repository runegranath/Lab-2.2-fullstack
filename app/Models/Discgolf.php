<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent-modell som representerar en disc i tabellen 'discgolf'.
 */
class Discgolf extends Model
{
    // Talar om för Laravel att tabellen heter 'discgolf' (singular) istället för standardnamnet 'discgolfs'
    protected $table = 'discgolf';

    // Tillåtna fält som får fyllas i via API:et 
    protected $fillable = [
        'name',
        'speed',
        'in_bag',
    ];
}
