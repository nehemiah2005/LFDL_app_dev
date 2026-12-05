<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lookbook extends Model
{
    protected $table = 'lookbook';
    protected $primaryKey = 'lookbook_id';

    protected $fillable = ['account_id', 'image', 'caption'];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id', 'account_id');
    }
}