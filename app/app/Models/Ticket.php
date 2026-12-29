<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Ticket offered for an event.
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $price Stored as an integer number of cents.
 * @property-read float $display_price Price in major currency units.
 */
class Ticket extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['title', 'description', 'price'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['price' => 'integer'];
    }

    /**
     * Convert the stored cents to the displayed currency value.
     */
    public function getDisplayPriceAttribute(): float
    {
        return $this->price / 100;
    }

    /**
     * Store a currency value as an integer number of cents.
     */
    public function setPriceAttribute(int|float|string $value): void
    {
        $this->attributes['price'] = (int) round((float) $value * 100);
    }
}
