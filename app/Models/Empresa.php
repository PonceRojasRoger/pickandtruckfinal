<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Empresa extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nombre',
        'nombre_anterior',
        'nombre_changed',
        'nombre_changed_at',
        'allows_user_name_change',
        'logo',
        'descripcion',
        'telefono',
        'direccion',
        'sitio_web',
        'verificada'
    ];
    
    protected $casts = [
        'nombre_changed' => 'boolean',
        'nombre_changed_at' => 'datetime',
        'allows_user_name_change' => 'boolean',
        'verificada' => 'boolean',
    ];

    /**
     * Relación con el usuario propietario de la empresa
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
