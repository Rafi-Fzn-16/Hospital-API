<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'doctors';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'specialization',
        'phone',
    ];

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}
