<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkCompletion extends Model
{
    protected $table = 'workcompletion';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $fillable = ['Remarks', 'Employee', 'TransDate', 'Process', 'WorkAllocation'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'Employee', 'Id_employee');
    }

    public function items(): HasMany
    {
        return $this->hasMany(WorkCompletionItem::class, 'IDM', 'ID');
    }

    public function workAllocation(): BelongsTo
    {
        return $this->belongsTo(WorkAllocation::class, 'WorkAllocation', 'SW');
    }
}
