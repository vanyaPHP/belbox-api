<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\BusinessCustomerFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $user_id
 * @property string $company_name
 * @property string $upn
 * @property string $company_address
 * @property string $iban
 * @property string $contact_phone_number
 * @property bool $is_approved
 * @property string|null $api_token
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 * @property-read Carbon|null $deleted_at
 *
 * @property-read User $user
 */
class BusinessCustomer extends Model
{
    /** @use HasFactory<BusinessCustomerFactory> */
    use HasUuids, SoftDeletes, HasFactory;

    protected $casts = [
        'is_approved' => 'bool',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
