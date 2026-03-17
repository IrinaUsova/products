<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Status extends Model
{
    use HasFactory;
    use SoftDeletes;
    public const NEW = 1;
    public const IN_PROCESS = 2;
    public const SUCCESS = 3;
    public const FAILED = 4;
    protected $table = 'statuses';
    protected $fillable = [
        'name',
    ];
    protected $hidden = [
         'created_at', 'updated_at', 'deleted_at',
    ];
}
