<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class About extends Model
{
    protected $fillable = ['judul','nama_pembuat','kelas_jurusan','deskripsi','email','telepon','instagram','alamat','foto'];
}
