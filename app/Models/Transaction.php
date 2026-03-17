<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

/**
 * @method Transaction typeTransaction(int $typeTransaction)
 * @method Transaction statusTransaction(int $statusTransaction)
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Transaction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'transactions';
    protected $fillable = [
        'amount', 'from_user_id', 'to_user_id', 'type_id', 'status_id', 'after'
    ];
    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at',
    ];
    public function scopeTypeTransaction(Builder $query, int $typeTransaction)
    {
        return $query->where('type_id', $typeTransaction);
    }

    public function scopeStatusTransaction(Builder $query, int $statusTransaction)
    {
        return $query->where('status_id', $statusTransaction);
    }
}
