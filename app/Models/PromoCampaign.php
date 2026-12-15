<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCampaign extends Model
{
    use HasFactory;

    protected $table = 'promos_campaigns';

    protected $fillable = [
        'title',
        'code',
        'type',
        'target_segment',
        'discount_type',
        'discount_value',
        'min_boxes',
        'valid_from',
        'valid_until',
        'status',
        'delivered_count',
        'opened_count',
        'clicked_count',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'min_boxes' => 'integer',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'delivered_count' => 'integer',
            'opened_count' => 'integer',
            'clicked_count' => 'integer',
        ];
    }
}
