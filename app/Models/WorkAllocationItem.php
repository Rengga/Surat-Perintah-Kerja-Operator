<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkAllocationItem extends Model
{
    protected $table = 'workallocationitem';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = ['IDM', 'Ordinal', 'Qty', 'Weight', 'FG'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'FG', 'Id_product');
    }

    public function workAllocation(): BelongsTo
    {
        return $this->belongsTo(WorkAllocation::class, 'IDM', 'ID');
    }
}
