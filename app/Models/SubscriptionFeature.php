<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SubscriptionFeature
 * 
 * @property int $id
 * @property string|null $titleAr
 * @property string|null $titleEn
 * @property bool|null $payed
 * @property bool|null $free
 * @property bool|null $active
 * @property int|null $displayOrder
 *
 * @package App\Models
 */
class SubscriptionFeature extends Model
{
	protected $table = 'subscriptionFeatures';
	public $timestamps = false;

	protected $casts = [
		'payed' => 'bool',
		'free' => 'bool',
		'active' => 'bool',
		'displayOrder' => 'int'
	];

	protected $fillable = [
		'titleAr',
		'titleEn',
		'payed',
		'free',
		'active',
		'displayOrder'
	];
}
