<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class AppointmentTranslation extends Model
{
    use HasFactory, HasRoles;
    protected $fillable = ['name', 'appointment_id'];

    public $timestamps = false;


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => 'array', // Converts JSON to PHP array
        ];
    }
}
