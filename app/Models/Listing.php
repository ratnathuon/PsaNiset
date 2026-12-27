<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'slug',
    'title',
    'description',
    'type',
    'swap_wanted',
    'category',
    'condition',
    'condition_detail',
    'price_minor',
    'currency',
    'retail_note',
    'campus',
    'campus_code',
    'pickup_campus',
    'pickup_spot',
    'pickup_tip',
    'status',
    'published_at',
])]
class Listing extends Model
{
    /** @var array<string, string> */
    public const array CATEGORIES = [
        'books' => 'Books & Study',
        'electronics' => 'Electronics',
        'dorm' => 'Dorm & Appliances',
        'clothing' => 'Clothing',
        'sports' => 'Sports & Fitness',
        'notes' => 'Notes & Gear',
        'freebies' => 'Freebies',
    ];

    /** @var array<string, string> */
    public const array CAMPUSES = [
        'RUPP' => 'RUPP Campus',
        'ITC' => 'ITC Campus',
        'NUM' => 'NUM Campus',
        'AUPP' => 'AUPP Campus',
        'CADT' => 'CADT Campus',
        'Norton' => 'Norton Campus',
    ];

    /** @var array<string, string> */
    public const array PICKUP_CAMPUSES = [
        'RUPP' => 'RUPP - Main Campus',
        'ITC' => 'ITC - Main Campus',
        'NUM' => 'NUM - Central Campus',
        'AUPP' => 'AUPP - Main Campus',
        'CADT' => 'CADT - Prek Leap Campus',
        'Norton' => 'Norton - Main Campus',
    ];

    /** @var list<string> */
    public const array TYPES = ['sale', 'free', 'swap'];

    /** @var list<string> */
    public const array CONDITIONS = ['New', 'Like new', 'Good', 'Fair', 'Gently used'];

    protected static function booted(): void
    {
        static::creating(function (Listing $listing): void {
            if (blank($listing->slug)) {
                $baseSlug = Str::slug($listing->title);
                $slug = $baseSlug;
                $suffix = 2;

                while (static::query()->where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$suffix;
                    $suffix++;
                }

                $listing->slug = $slug;
            }
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'price_minor' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return HasMany<ListingPhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('sort_order');
    }

    /** @return HasMany<OrderItem, $this> */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** @param Builder<Listing> $query */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('status', 'available')->whereNotNull('published_at');
    }
}
