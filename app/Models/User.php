<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'nomor_identitas', // NISN atau NIP
        'nama',
        'name',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'jenis_kelamin',
        'kelas',
        'no_telepon',
        'alamat',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'tanggal_lahir' => 'date',
    ];

    // --- RELASI ---

    /**
     * Relasi many-to-many ke tabel roles (pivot role_user).
     * Satu user dapat memiliki lebih dari satu peran.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class, 'user_id');
    }

    public function ijazah(): HasOne
    {
        return $this->hasOne(Ijazah::class, 'user_id');
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(Rapor::class, 'user_id');
    }

    public function kenaikanKelas(): HasMany
    {
        return $this->hasMany(KenaikanKelas::class, 'user_id');
    }

    /**
     * Relasi untuk melacak admin yang menginput user ini
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi untuk melacak admin yang memperbarui user ini
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Getter / Setter — mapping name ↔ nama (Breeze compatibility)

    public function getNameAttribute(): string
    {
        return $this->nama;
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['nama'] = $value;
    }

    public function getNisn(): string
    {
        return (string) $this->nomor_identitas;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getTempatLahir(): string
    {
        return $this->tempat_lahir;
    }

    public function getTanggalLahir()
    {
        return $this->tanggal_lahir;
    }

    public function getAgama(): string
    {
        return $this->agama;
    }

    public function getJenisKelamin(): string
    {
        return $this->jenis_kelamin;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getCreatedBy(): string
    {
        return $this->creator ? $this->creator->nama : '-';
    }

    public function getUpdatedBy(): string
    {
        return $this->updater ? $this->updater->nama : '-';
    }

    public function getCreatedAt(): string
    {
        return $this->created_at ? $this->created_at->format('d-m-Y H:i:s') : '-';
    }

    public function getUpdatedAt(): string
    {
        return $this->updated_at ? $this->updated_at->format('d-m-Y H:i:s') : '-';
    }

    // Setter

    public function setAgama(string $agama): void
    {
        $this->attributes['agama'] = $agama;
        $this->save();
    }

    public function setEmail(string $email): void
    {
        // Validasi format email
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }
        $this->attributes['email'] = $email;
        $this->save();
    }

    public function setPassword(string $password): void
    {
        // Enkripsi menggunakan bcrypt/hashed
        $this->attributes['password'] = Hash::make($password);
        $this->save();
    }

    public function setRole(string $role): void
    {
        $this->attributes['role'] = $role;
        $this->save();
    }

    // Logika keamanan untuk role

    /**
     * Memeriksa apakah user memiliki role tertentu.
     * Mengecek via pivot role_user terlebih dahulu, lalu fallback ke kolom role legacy.
     * Digunakan pada middleware RoleMiddleware dan pengecekan di controller.
     */
    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;

        // Multi-role: cukup salah satu role yang cocok
        return $this->roles()->whereIn('kode', $roles)->exists()
            || in_array($this->role, $roles, true);
    }

    /**
     * Menetapkan (sync) peran user berdasarkan kode role.
     * Contoh: $user->assignRoles(['admin', 'guru']);
     */
    public function assignRoles(array $kodeRoles): void
    {
        $this->roles()->sync(
            Role::whereIn('kode', $kodeRoles)->pluck('id')->all()
        );
    }
}
