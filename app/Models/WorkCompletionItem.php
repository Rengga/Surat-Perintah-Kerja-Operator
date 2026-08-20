<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkCompletionItem extends Model
{
    protected $table = 'workcompletionitem';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = ['IDM', 'Ordinal', 'Qty', 'Weight', 'LinkID', 'LinkOrd', 'FG'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'FG', 'Id_product');
    }
    public function workAllocationItem(): BelongsTo
    {
        return $this->belongsTo(WorkAllocationItem::class, 'LinkID', 'IDM');
    }
}
