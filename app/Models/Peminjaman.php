<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\User;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $fillable = [
        'user_id', 'tanggal_pinjam', 'tanggal_kembali', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsToMany(Buku::class, 'detail_peminjaman')->withPivot('jumlah');
    }

    public function detail_peminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }


    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }
}
