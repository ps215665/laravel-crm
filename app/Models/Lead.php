<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Lead extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'title', 'description', 'status', 'value', 'source',
        'assigned_to', 'contact_id', 'company_id', 'ai_score',
        'expected_close_date', 'last_contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'expected_close_date' => 'date',
            'last_contacted_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'value', 'source', 'assigned_to'])
            ->logOnlyDirty();
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class);
    }

    public function attachments()
    {
        return $this->hasMany(LeadAttachment::class);
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    public function tasks()
    {
        return $this->morphMany(Task::class, 'taskable');
    }

    // Status pipeline helpers
    public static function getStatusOptions(): array
    {
        return ['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $transitions = [
            'new' => ['contacted', 'lost'],
            'contacted' => ['qualified', 'lost'],
            'qualified' => ['proposal', 'lost'],
            'proposal' => ['won', 'lost'],
            'won' => [],
            'lost' => ['new'],
        ];

        return in_array($newStatus, $transitions[$this->status] ?? []);
    }
}
