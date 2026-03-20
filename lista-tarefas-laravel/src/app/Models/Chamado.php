<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use Carbon\Carbon;

class Chamado extends Model
{
    protected $fillable = ['titulo', 'descricao', 'prioridade', 'status', 'data_abertura', 'tecnico_id', 'categoria_id', 'user_id'];

    protected $casts = [
        'data_abertura' => 'datetime',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isLate(): bool
    {
        if ($this->status === 'resolvido' || $this->status === 'fechado') {
            return false;
        }

        if ($this->categoria && $this->categoria->sla_horas) {
            $prazoLimite = $this->data_abertura->addHours($this->categoria->sla_horas);
            return Carbon::now()->greaterThan($prazoLimite);
        }

        return false; // Se não houver SLA definido, não consideramos atrasado
    }

    public function scopeLate($query)
    {
        return $query->whereNotIn('status', ['resolvido', 'fechado'])
            ->whereHas('categoria', function ($q) {
                $q->whereNotNull('sla_horas');
            })
            ->whereRaw('DATE_ADD(data_abertura, INTERVAL categorias.sla_horas HOUR) < NOW()');
    }
}
