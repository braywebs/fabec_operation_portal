<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashRequest extends Model
{
    use HasFactory;

    protected $table = 'requests';
    protected $primaryKey = 'request_id';

    public $timestamps = true; // important since you use created_at & updated_at

    protected $fillable = [
        'request_name',
        'date',
        'department_name',
        'site',
        'service_category',
        'mode_of_payment',
        'bank_no',
        'phone_no',
        'description',
        'total_amount',
        'words_amount',
        'uploadfile1',
        'uploadfile2',
        'username',
    ];

    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:2',
    ];
}