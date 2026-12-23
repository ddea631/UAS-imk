<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['title', 'year', 'type', 'abstract', 'keywords', 'url'])]
class Publication extends Model
{
    public function researchers(): BelongsToMany
    {
        return $this->belongsToMany(Researcher::class);
    }

    public function typeLabel(): string
    {
        return self::typeLabels()[$this->type] ?? Str::ucfirst((string) $this->type);
    }

    /**
     * @return array<string, string>
     */
    public static function typeLabels(): array
    {
        return [
            'jurnal' => 'Jurnal',
            'prosiding' => 'Prosiding',
            'buku' => 'Buku',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function keywordList(): array
    {
        return collect(explode(',', (string) $this->keywords))
            ->map(fn (string $keyword) => trim($keyword))
            ->filter()
            ->values()
            ->all();
    }
}
