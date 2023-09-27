<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EngrLevel extends Model
{
    use HasFactory;
    protected $fillable = ['level','rate'];
}
