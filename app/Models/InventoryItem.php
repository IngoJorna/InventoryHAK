<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class InventoryItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'type',
        'location',
        'amount',
        'description',
        'picture',
        'linked_items',
    ];

    protected $casts = [
        'linked_items' => 'array',
        'amount' => 'integer',
    ];

    public function linkedItems(): BelongsToMany
    {
        return $this->belongsToMany(
            InventoryItem::class,
            'inventory_item_links',
            'item_id',
            'linked_item_id'
        );
    }

    public function linkedByItems(): BelongsToMany
    {
        return $this->belongsToMany(
            InventoryItem::class,
            'inventory_item_links',
            'linked_item_id',
            'item_id'
        );
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'A/V' => 'bg-blue-100 text-blue-800',
            'General' => 'bg-gray-100 text-gray-800',
            'Power' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'Cable' => 'bg-green-100 text-green-800',
            'Device' => 'bg-purple-100 text-purple-800',
            'Accessory' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getLocationColorAttribute(): string
    {
        return match($this->location) {
            'Box A' => 'bg-red-100 text-red-800',
            'Box B' => 'bg-blue-100 text-blue-800',
            'Box C' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
