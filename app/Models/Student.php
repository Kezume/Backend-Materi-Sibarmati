<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Menentukan field mana saja yang boleh diisi secara massal
    protected $fillable = ['nama', 'nim', 'status'];
}
