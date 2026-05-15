<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Concept extends Model
{
    use SoftDeletes;

    protected $fillable = ['domain_id', 'user_id', 'title', 'explanation', 'difficulty', 'status'];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function generatedQuestions(): HasMany
    {
        return $this->hasMany(GeneratedQuestion::class);
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'to_review'   => 'À revoir',
            'in_progress' => 'En cours',
            'mastered'    => 'Maîtrisé',
        };
    }

    public function difficultyLabel(): string
    {
        return match($this->difficulty) {
            'junior' => 'Junior',
            'mid'    => 'Mid',
            'senior' => 'Senior',
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'to_review'   => 'bg-red-100 text-red-800',
            'in_progress' => 'bg-yellow-100 text-yellow-800',
            'mastered'    => 'bg-green-100 text-green-800',
        };
    }

    public function difficultyColor(): string
    {
        return match($this->difficulty) {
            'junior' => 'bg-blue-100 text-blue-800',
            'mid'    => 'bg-purple-100 text-purple-800',
            'senior' => 'bg-gray-800 text-white',
        };
    }
}