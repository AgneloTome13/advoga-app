<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    protected $table = 'legal_cases';

    protected $fillable = [
        'case_number', 'title', 'description', 'status', 'priority',
        'client_id', 'lawyer_id', 'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'closed_at' => 'datetime',
        ];
    }

    public const STATUSES = [
        'new' => 'Novo',
        'in_analysis' => 'Em Análise',
        'in_progress' => 'Em Curso',
        'awaiting_documents' => 'Aguarda Documentos',
        'awaiting_decision' => 'Aguarda Decisão',
        'hearing_scheduled' => 'Audiência Marcada',
        'suspended' => 'Suspenso',
        'closed' => 'Encerrado',
        'archived' => 'Arquivado',
    ];

    public const PRIORITIES = [
        'low' => 'Baixa',
        'normal' => 'Normal',
        'high' => 'Alta',
        'urgent' => 'Urgente',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lawyer()
    {
        return $this->belongsTo(Lawyer::class);
    }

    public function updates()
    {
        return $this->hasMany(CaseUpdate::class)->latest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }
}
