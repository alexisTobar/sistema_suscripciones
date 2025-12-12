<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;
    // Permite editar el estado masivamente
    protected $fillable = ['estado', 'prox_vencimiento']; 
}
