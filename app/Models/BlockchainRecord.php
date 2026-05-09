<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockchainRecord extends Model
{
    protected $guarded = [];

    public $timestamps = false;

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }
}
