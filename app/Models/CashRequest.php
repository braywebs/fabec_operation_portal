<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashRequest extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'requests';
    protected $primaryKey = 'request_id';
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'request_name',
        'date',
        'department_name',
        'site',
        'service_category',
        'mode_of_payment',
        'bank_name',
        'phone_provider',
        'phone_no',
        'bank_no',
        'description',
        'uploadfile1',
        'uploadfile2',
        'total_amount',
        'words_amount',
        'status',
        'submitted_by',
        'approved_by',
        'approved_at',
        'rejection_reason'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PROCESSED = 'processed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all available statuses
     *
     * @return array
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_PROCESSED => 'Processed',
            self::STATUS_CANCELLED => 'Cancelled'
        ];
    }

    /**
     * Department constants
     */
    const DEPARTMENTS = [
        'Administration',
        'Informatics',
        'Engineering',
        'Human Resource (HR)',
        'Finance',
        'Procurement'
    ];

    /**
     * Payment modes
     */
    const PAYMENT_MODES = [
        'Cash',
        'Phone',
        'Bank'
    ];

    /**
     * Phone service providers
     */
    const PHONE_PROVIDERS = [
        'Vodacom',
        'Tigo',
        'Airtel',
        'Halotel',
        'TTCL',
        'Zantel'
    ];

    /**
     * Get the user who submitted the request
     */
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * Get the user who approved the request
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope a query to only include pending requests
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include approved requests
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Check if request is pending
     *
     * @return bool
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if request is approved
     *
     * @return bool
     */
    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Get formatted amount with currency
     *
     * @return string
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->total_amount, 2) . ' TSH /=';
    }
}