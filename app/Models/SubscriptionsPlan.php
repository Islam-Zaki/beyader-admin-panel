<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subscription;

/**
 * Class SubscriptionsPlan
 * 
 * @property int $id
 * @property string|null $titleEn
 * @property string|null $titleAr
 * @property string|null $descriptionEn
 * @property string|null $descriptionAr
 * @property float|null $fees
 * @property bool|null $payed
 * @property int|null $periodDays
 * @property int|null $periodMonths
 * @property int|null $displayOrder
 * @property bool|null $defaultPlan
 * @property string|null $planId
 * @property string|null $iosPlanId
 * @property bool|null $active
 * @property string|null $google_product_id
 * @property string|null $apple_product_id
 *
 * @package App\Models
 */
class SubscriptionsPlan extends Model
{
	protected $table = 'subscriptionsPlans';
	public $timestamps = false;

	protected $casts = [
		'fees' => 'float',
		'payed' => 'bool',
		'periodDays' => 'int',
		'periodMonths' => 'int',
		'displayOrder' => 'int',
		'defaultPlan' => 'bool',
		'active' => 'bool'
	];

	protected $fillable = [
		'titleEn',
		'titleAr',
		'descriptionEn',
		'descriptionAr',
		'fees',
		'payed',
		'periodDays',
		'periodMonths',
		'displayOrder',
		'defaultPlan',
		'planId',
		'iosPlanId',
		'active',
		'google_product_id',
		'apple_product_id'
	];
	public function subscriptions()
	{
		return $this->hasMany(Subscription::class, 'planId');
	}
}
