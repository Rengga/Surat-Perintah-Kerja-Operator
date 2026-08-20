<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkAllocation extends Model
{
    protected $table = 'workallocation';

    protected $primaryKey = 'ID';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'Remarks',
        'Employee',
        'TransDate',
        'Process',
        'SW',
    ];

    protected $casts = [
        'TransDate' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'Employee',
            'Id_employee'
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(
            WorkAllocationItem::class,
            'IDM',
            'ID'
        );
    }

    public function workCompletion()
    {
        return $this->hasOne(
            WorkCompletion::class,
            'WorkAllocation',
            'SW'
        );
    }
}
