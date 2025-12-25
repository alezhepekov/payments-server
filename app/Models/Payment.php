<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'amount',
        'currency',
        'status',
        'created_at'
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'public.payments';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'uuid';

    // /**
    //  * The storage disable date of updated column.
    //  *
    //  * @var string
    //  */
    protected $dateFormat = 'Y-m-d\TH:i:s.u\Z';

    // /**
    //  * The storage format of the model's date columns.
    //  *
    //  * @var string
    //  */
    const UPDATED_AT = null;

    // /**
    //  * Payment ID
    //  *
    //  * @var string
    //  */
    protected $uuid = '';

    // /**
    //  * Payment amount
    //  *
    //  * @var double
    //  */
    protected $amount = 0;

    // /**
    //  * Payment amount
    //  *
    //  * @var string
    //  */
    protected $currency = [
        'RUB',
        'EUR',
        'USD',
    ];

    // /**
    //  * Payment status
    //  *
    //  * @var string
    //  */
    protected $status = [
        'pending',
        'success',
        'failed',
    ];

    // /**
    //  * Payment date
    //  *
    //  * @var string
    //  */
    protected $created_at = '';
}
