<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassDate extends Model
{
    public const DAY_NAMES = ['Sv', 'Pr', 'Ot', 'Tr', 'Ce', 'Pk', 'Se'];

    public const MONTH_NAMES = ['janv.', 'febr.', 'marts', 'apr.', 'maijs', 'jūn.', 'jūl.', 'aug.', 'sept.', 'okt.', 'nov.', 'dec.'];

    protected $fillable = ['date', 'start_time', 'end_time', 'capacity', 'is_active', 'note'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_active' => 'boolean',
            'capacity' => 'integer',
        ];
    }

    /** Store as plain Y-m-d so unique checks and lookups match on every DB driver. */
    protected function date(): Attribute
    {
        return Attribute::make(set: fn ($value) => $value ? Carbon::parse($value)->toDateString() : null);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Active dates from today onwards. */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereDate('date', '>=', today())
            ->orderBy('date');
    }

    public function timeRange(): string
    {
        return substr($this->start_time, 0, 5).'–'.substr($this->end_time, 0, 5);
    }

    public function dayName(): string
    {
        return self::DAY_NAMES[$this->date->dayOfWeek];
    }

    public function monthName(): string
    {
        return self::MONTH_NAMES[$this->date->month - 1];
    }

    public function label(): string
    {
        return $this->date->day.'. '.$this->monthName().', '.$this->timeRange();
    }

    public function isFull(): bool
    {
        $count = $this->registrations_count ?? $this->registrations()->count();

        return $this->capacity !== null && $count >= $this->capacity;
    }
}
