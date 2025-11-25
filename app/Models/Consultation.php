<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Consultation
 * 
 * @property int $id
 * @property int|null $userId
 * @property int|null $consultantId
 * @property int|null $packageId
 * @property Carbon|null $reservationDate
 * @property Carbon|null $consultationDate
 * @property int|null $slotId
 * @property bool|null $status
 * @property int|null $paymentMethod
 * @property string|null $paymentGateway
 * @property string|null $paymentrefrence
 * @property float|null $payedValue
 * @property int|null $rate
 * @property string|null $review
 * @property Carbon|null $reviewDate
 * @property bool|null $active
 * @property string|null $cancelReason
 *
 * @package App\Models
 */
class Consultation extends Model
{
	protected $table = 'consultations';
	public $timestamps = false;

	protected $casts = [
		'userId' => 'int',
		'consultantId' => 'int',
		'packageId' => 'int',
		'reservationDate' => 'datetime',
		'consultationDate' => 'datetime',
		'slotId' => 'int',
		'status' => 'bool',
		'paymentMethod' => 'int',
		'payedValue' => 'float',
		'rate' => 'int',
		'reviewDate' => 'datetime',
		'active' => 'bool'
	];

	protected $fillable = [
		'userId',
		'consultantId',
		'packageId',
		'reservationDate',
		'consultationDate',
		'slotId',
		'status',
		'paymentMethod',
		'paymentGateway',
		'paymentrefrence',
		'payedValue',
		'rate',
		'review',
		'reviewDate',
		'active',
		'cancelReason'
	];
}
