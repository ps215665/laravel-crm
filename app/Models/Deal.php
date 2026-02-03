<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Deal extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'title', 'description', 'value', 'stage', 'probability',
        'expected_close_date', 'actual_close_date',
        'contact_id', 'company_id', 'lead_id', 'assigned_to',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'expected_close_date' => 'date',
            'actual_close_date' => 'date',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'value', 'stage', 'probability', 'assigned_to'])
            ->logOnlyDirty();
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tasks()
    {
        return $this->morphMany(Task::class, 'taskable');
    }

    public static function getStageOptions(): array
    {
        return ['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'];
    }

    public function getWeightedValueAttribute(): float
    {
        return (float) $this->value * ($this->probability / 100);
    }
}
