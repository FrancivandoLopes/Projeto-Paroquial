<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'type', 'title', 'community_id', 'ministry_id', 'weekday', 'special_date',
        'start_time', 'end_time', 'location', 'notes', 'active',
    ];

    protected function casts(): array
    {
        return [
            'special_date' => 'date',
            'weekday' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function ministry(): BelongsTo
    {
        return $this->belongsTo(Ministry::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /** Domingo a sábado, depois por horário. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByRaw('special_date IS NULL DESC')
            ->orderBy('special_date')
            ->orderBy('weekday')
            ->orderBy('start_time');
    }

    public function typeLabel(): string
    {
        return config('portal.schedule_types')[$this->type] ?? ucfirst($this->type);
    }

    /** "Domingo" ou "sábado, 28 de novembro". */
    public function dayLabel(): string
    {
        if ($this->special_date) {
            return $this->special_date->translatedFormat('l, d \d\e F');
        }

        return config('portal.weekdays')[$this->weekday] ?? '';
    }

    /** "19h" ou "19h às 21h". */
    public function timeLabel(): string
    {
        $label = format_time($this->start_time);

        return $this->end_time ? $label.' às '.format_time($this->end_time) : $label;
    }

    /** Próxima ocorrência a partir de $from (null se for data única já passada). */
    public function nextOccurrence(?CarbonInterface $from = null): ?CarbonInterface
    {
        $from = $from ?? now();

        if ($this->special_date) {
            $date = $this->special_date->copy()->setTimeFromTimeString($this->start_time);

            return $date->gte($from) ? $date : null;
        }

        if ($this->weekday === null) {
            return null;
        }

        $date = $from->copy()->startOfDay()->setTimeFromTimeString($this->start_time);
        $date = $date->addDays(($this->weekday - $date->dayOfWeek + 7) % 7);

        return $date->lt($from) ? $date->addWeek() : $date;
    }
}
