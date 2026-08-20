<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $table = 'employee';

    protected $primaryKey = 'Id_employee';

    public $timestamps = false;

    protected $fillable = [
        'entry_date',
        'nama',
        'rank',
        'gender',
    ];

    public function workAllocations(): HasMany
    {
        return $this->hasMany(
            WorkAllocation::class,
            'Employee',
            'Id_employee'
        );
    }
}
