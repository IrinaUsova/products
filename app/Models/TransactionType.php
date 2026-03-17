<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionType extends Model
{
    use HasFactory;
    use SoftDeletes;
    public const INCOME = 1;
    public const OUTFLOW = 2;
    public const TRANSFER = 3;
    protected $table = 'transaction_types';
    protected $fillable = [
        'name',
    ];
    protected $hidden = [
         'created_at', 'updated_at', 'deleted_at',
    ];
}
