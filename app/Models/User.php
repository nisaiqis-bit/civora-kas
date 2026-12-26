<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';

    protected $fillable = ['nama', 'username', 'password', 'foto', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed']; // otomatis di-hash saat disimpan
    }

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'id_user', 'id_user');
    }

    /** URL foto profil, atau null bila belum punya foto. */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    /** Inisial (maks. 2 huruf) untuk avatar pengganti foto. */
    public function getInisialAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->nama)))->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }

    /** Ganti atau hapus foto; berkas lama ikut dibersihkan dari storage. */
    public function ubahFoto(?UploadedFile $file, bool $hapus = false): void
    {
        if (! $file && ! $hapus) {
            return;
        }
        if ($this->foto) {
            Storage::disk('public')->delete($this->foto);
        }
        $this->update(['foto' => $file ? $file->store('foto', 'public') : null]);
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }
}
