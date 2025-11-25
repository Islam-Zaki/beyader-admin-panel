<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentOption
 * 
 * @property int $id
 * @property string|null $titleEn
 * @property string|null $titleAr
 * @property int|null $paymentMethod
 * @property string|null $paymentGateway
 * @property string|null $icon
 * @property string|null $descriptionEn
 * @property string|null $descriptionAr
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property bool|null $platform
 * @property bool|null $type
 *
 * @package App\Models
 */
class PaymentOption extends Model
{
	protected $table = 'paymentOptions';
	public $timestamps = false;

	protected $casts = [
		'paymentMethod' => 'int',
		'displayOrder' => 'int',
		'active' => 'bool',
		'platform' => 'bool',
		'type' => 'bool'
	];

	protected $fillable = [
		'titleEn',
		'titleAr',
		'paymentMethod',
		'paymentGateway',
		'icon',
		'descriptionEn',
		'descriptionAr',
		'displayOrder',
		'active',
		'platform',
		'type'
	];
}
