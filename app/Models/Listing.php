<?php

namespace App\Models;

use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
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
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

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

    public const string STATUS_ACTIVE = 'available';

    public const string STATUS_SOLD = 'sold';

    public const string STATUS_REMOVED = 'removed';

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
            'removed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->seller();
    }

    /** @return BelongsTo<User, $this> */
    public function removedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'removed_by');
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

    /** @return HasMany<Report, $this> */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function getListingIdAttribute(): string
    {
        return '#PSN-'.str_pad((string) $this->getKey(), 4, '0', STR_PAD_LEFT);
    }

    public function getPriceAttribute(): string
    {
        return match ($this->type) {
            'free' => 'Free',
            'swap' => 'Swap',
            default => $this->currency === 'KHR'
                ? '៛'.number_format((int) $this->price_minor)
                : '$'.number_format(((int) $this->price_minor) / 100, ((int) $this->price_minor) % 100 === 0 ? 0 : 2),
        };
    }

    public function removeBy(User $admin, string $reason): bool
    {
        $now = now();

        $removed = DB::transaction(function () use ($admin, $reason, $now): bool {
            $listing = static::query()->lockForUpdate()->findOrFail($this->getKey());

            if ($listing->status === self::STATUS_REMOVED) {
                return false;
            }

            $listing->previous_status = $listing->status;
            $listing->status = self::STATUS_REMOVED;
            $listing->removed_reason = $reason;
            $listing->removed_by = $admin->getKey();
            $listing->removed_at = $now;
            $listing->save();

            $listing->reports()
                ->open()
                ->update([
                    'status' => Report::STATUS_ACTIONED,
                    'reviewed_by' => $admin->getKey(),
                    'reviewed_at' => $now,
                    'resolution_note' => $reason,
                ]);

            return true;
        });

        if ($removed) {
            $this->refresh();
        }

        return $removed;
    }

    /** @param Builder<Listing> $query */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('status', self::STATUS_ACTIVE)
            ->whereNotNull('published_at')
            ->whereHas('seller', fn (Builder $sellerQuery) => $sellerQuery->whereNull('suspended_at'));
    }

    /** @param Builder<Listing> $query */
    public function scopeActive(Builder $query): void
    {
        $this->scopeAvailable($query);
    }
}
