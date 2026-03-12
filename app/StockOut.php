<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    protected $table = 'stock_out';

    public $timestamps = false;

    protected $fillable = [
        'supplier_id',
        'reason',
        'to_branch',
        'processed_by',
        'notes',
        'date',
        'archived',
    ];

    protected $casts = [
        'date' => 'date',
        'archived' => 'boolean',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function details()
    {
        return $this->hasMany(StockOutDetail::class, 'stock_out_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /* ================= SCOPES ================= */

    public function scopeActive($query)
    {
        return $query->where('archived', false);
    }

    public function scopeArchived($query)
    {
        return $query->where('archived', true);
    }
}
