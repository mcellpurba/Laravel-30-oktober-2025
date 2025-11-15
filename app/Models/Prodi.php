<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prodi extends Model
{
    use HasFactory;
    protected $table = 'prodi';
    protected $primaryKey = 'id';
    protected $fillable = ['id_prodi', 'fakultasid', 'nama_prodi', 'alamat_prodi'];
    
    public function fakultas() {
        return $this->belongsTo(Fakultas::class, 'fakultasid');
    }
}
