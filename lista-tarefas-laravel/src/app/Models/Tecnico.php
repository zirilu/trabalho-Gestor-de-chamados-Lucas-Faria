<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tecnico extends Model
{
    protected $fillable = ['nome', 'email', 'especialidade'];

    public function chamados(): HasMany
    {
        return $this->hasMany(Chamado::class);
    }
}
