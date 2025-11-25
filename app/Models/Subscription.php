<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Academic;
use App\Models\AcademicLevel;
use App\Models\SubscriptionsPlan;

/**
 * Class Subscription
 * 
 * @property int $id
 * @property int|null $userId
 * @property int|null $planId
 * @property int|null $academicId
 * @property int|null $academicLevelId
 * @property Carbon|null $subscripDate
 * @property Carbon|null $subscriptionEndDate
 * @property float|null $payedValue
 * @property string|null $paymentGateway
 * @property bool|null $paymentMethod
 * @property string|null $paymentRefrence
 * @property bool|null $platform
 *
 * @package App\Models
 */
class Subscription extends Model
{
	protected $table = 'subscriptions';
	public $timestamps = false;

	protected $casts = [
		'userId' => 'int',
		'planId' => 'int',
		'academicId' => 'int',
		'academicLevelId' => 'int',
		'subscripDate' => 'datetime',
		'subscriptionEndDate' => 'datetime',
		'payedValue' => 'float',
		'paymentMethod' => 'bool',
		'platform' => 'bool'
	];

	protected $fillable = [
		'userId',
		'planId',
		'academicId',
		'academicLevelId',
		'subscripDate',
		'subscriptionEndDate',
		'payedValue',
		'paymentGateway',
		'paymentMethod',
		'paymentRefrence',
		'platform'
	];
	public function user()
	{
		return $this->belongsTo(User::class, 'userId');
	}
	public function academic()
	{
		return $this->belongsTo(Academic::class, 'academicId');
	}
	public function academicLevel()
	{
		return $this->belongsTo(AcademicLevel::class, 'academicLevelId');
	}
	public function plan()
	{
		return $this->belongsTo(SubscriptionsPlan::class, 'planId');
	}
}
