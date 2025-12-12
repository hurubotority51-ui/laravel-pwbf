<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';
    protected $primaryKey = 'idrekam_medis';
    public $timestamps = false;

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'idpet');
    }

    public function dokter()
    {
        return $this->belongsTo(RoleUser::class, 'dokter_pemeriksa');
    }

    public function detail()
    {
        return $this->hasMany(DetailRekamMedis::class, 'idrekam_medis');
    }
}
