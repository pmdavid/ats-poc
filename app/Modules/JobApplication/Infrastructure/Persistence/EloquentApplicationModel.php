<?php

namespace App\Modules\JobApplication\Infrastructure\Persistence;

use App\Modules\JobApplication\Domain\Enums\ApplicationStatus;
use Database\Factories\EloquentApplicationModelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EloquentApplicationModel extends Model
{
    use HasFactory;

    protected $table = 'applications';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'status' => ApplicationStatus::class,
        'applied_at' => 'datetime',
    ];

    protected static function newFactory(): EloquentApplicationModelFactory
    {
        return EloquentApplicationModelFactory::new();
    }

    protected $fillable = [
        'id', 'full_name', 'email', 'position', 'cv_text', 'notes', 'status', 'ai_summary', 'ai_score', 'applied_at'
    ];

    public function hasStatusProcessed(): bool
    {
        return $this->status === ApplicationStatus::PROCESSED;
    }

    public function hasStatusPending(): bool
    {
        return $this->status === ApplicationStatus::PENDING;
    }


}
