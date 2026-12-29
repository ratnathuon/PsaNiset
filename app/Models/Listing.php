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
    'listing_id',
    'slug',
    'title',
    'price',
    'price_numeric',
    'retail_note',
    'badge',
    'type',
    'campus',
    'campus_code',
    'category',
    'condition',
    'condition_detail',
    'pickup_campus',
    'pickup_spot',
    'pickup_tip',
    'payment_methods',
    'description',
    'image_path',
    'posted_label',
    'seller_meta',
])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    public const string STATUS_ACTIVE = 'active';

    public const string STATUS_SOLD = 'sold';

    public const string STATUS_REMOVED = 'removed';

    /**
     * Supported marketplace filter categories.
     *
     * @var array<string, string>
     */
    public const array CATEGORIES = [
        'all' => 'All categories',
        'books' => 'Books & Study',
        'electronics' => 'Electronics',
        'dorm' => 'Dorm & Appliances',
        'clothing' => 'Clothing',
        'sports' => 'Sports & Fitness',
        'notes' => 'Notes & Gear',
        'freebies' => 'Freebies',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_numeric' => 'integer',
            'seller_meta' => 'array',
            'removed_at' => 'datetime',
        ];
    }

    /**
     * Get the user who owns this listing.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin user who removed this listing.
     */
    public function removedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'removed_by');
    }

    /**
     * Get the reports submitted against this listing.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Remove this listing and mark all of its open reports as actioned.
     *
     * Returns false without modifying the listing if it is already removed.
     */
    public function removeBy(User $admin, string $reason): bool
    {
        if ($this->status === self::STATUS_REMOVED) {
            return false;
        }

        $now = now();

        DB::transaction(function () use ($admin, $reason, $now): void {
            $this->previous_status = $this->status;
            $this->status = self::STATUS_REMOVED;
            $this->removed_reason = $reason;
            $this->removed_by = $admin->id;
            $this->removed_at = $now;
            $this->save();

            $this->reports()
                ->open()
                ->update([
                    'status' => Report::STATUS_ACTIONED,
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => $now,
                    'resolution_note' => $reason,
                ]);
        });

        return true;
    }

    /**
     * Scope the query to only active listings.
     *
     * @param  Builder<Listing>  $query
     * @return Builder<Listing>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_ACTIVE)
            ->whereHas('user', fn (Builder $userQuery): Builder => $userQuery->whereNull('suspended_at'));
    }

    /**
     * Transform this listing into the array shape expected by marketplace views.
     *
     * @return array<string, mixed>
     */
    public function toMarketplaceArray(?int $otherListingsCount = null): array
    {
        $imageUrl = asset($this->image_path);
        $sellerName = $this->user?->name ?? 'Student Seller';
        $firstName = $this->user?->first_name ?: Str::before($sellerName, ' ');
        $lastName = $this->user?->last_name ?: trim(Str::after($sellerName, ' '));
        $initials = Str::upper(
            Str::substr($firstName, 0, 1).
            Str::substr($lastName ?: $firstName, 0, 1)
        );

        $meta = is_array($this->seller_meta) ? $this->seller_meta : [];
        $schoolYear = $meta['school_year'] ?? collect([
            $this->user?->university,
            $this->user?->major,
        ])->filter()->implode(' · ');

        $memberSince = $meta['member_since'] ?? $this->user?->created_at?->format('Y');

        if ($otherListingsCount === null) {
            $otherListingsCount = self::query()
                ->active()
                ->where('user_id', $this->user_id)
                ->where('id', '!=', $this->id)
                ->count();
        }

        return [
            'id' => $this->id,
            'seller_id' => $this->user_id,
            'listing_id' => $this->listing_id,
            'slug' => $this->slug,
            'posted_at' => $this->posted_label ?: ($this->created_at ? 'Posted '.$this->created_at->diffForHumans() : 'Recently posted'),
            'title' => $this->title,
            'price' => $this->price,
            'price_numeric' => $this->price_numeric,
            'retail_note' => $this->retail_note,
            'badge' => $this->badge,
            'type' => $this->type,
            'status' => $this->status,
            'campus' => $this->campus,
            'campus_code' => $this->campus_code,
            'category' => $this->category,
            'category_label' => self::CATEGORIES[$this->category] ?? Str::title($this->category),
            'condition' => $this->condition,
            'condition_detail' => $this->condition_detail ?: $this->condition,
            'pickup_campus' => $this->pickup_campus ?: $this->campus,
            'pickup_spot' => $this->pickup_spot,
            'pickup_tip' => $this->pickup_tip,
            'payment_methods' => $this->payment_methods,
            'description' => $this->description,
            'image' => $imageUrl,
            'photos' => [
                ['src' => $imageUrl, 'position' => 'object-center', 'label' => 'Front view'],
                ['src' => $imageUrl, 'position' => 'object-top scale-110', 'label' => 'Close-up top'],
                ['src' => $imageUrl, 'position' => 'object-bottom scale-110', 'label' => 'Detail view'],
            ],
            'seller' => [
                'name' => $sellerName,
                'initials' => $initials,
                'school_year' => $schoolYear,
                'reply_time' => $meta['reply_time'] ?? null,
                'rating' => $meta['rating'] ?? null,
                'reviews' => $meta['reviews'] ?? null,
                'deals' => $meta['deals'] ?? null,
                'member_since' => $memberSince,
                'other_listings_count' => $otherListingsCount,
            ],
        ];
    }
}
