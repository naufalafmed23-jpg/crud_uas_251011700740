<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeralatanLab extends Model
{
    use HasFactory;

    protected $table = 'peralatan_labs';

    protected $fillable = [
        'kode_alat',
        'gambar',
        'nama_alat',
        'jenis',
        'kondisi',
        'lokasi',
    ];
}