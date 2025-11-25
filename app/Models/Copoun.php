<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Copoun
 * 
 * @property int $id
 * @property string|null $copoun
 * @property bool|null $discountType
 * @property int|null $copounValue
 * @property bool|null $copounFor
 * @property string|null $copountDetails
 * @property Carbon|null $startDate
 * @property Carbon|null $endDate
 * @property int|null $allowedCount
 * @property int|null $usedCount
 * @property bool|null $active
 *
 * @package App\Models
 */
class Copoun extends Model
{
	protected $table = 'copouns';
	public $timestamps = false;

	protected $casts = [
		'discountType' => 'bool',
		'copounValue' => 'int',
		'copounFor' => 'bool',
		'startDate' => 'datetime',
		'endDate' => 'datetime',
		'allowedCount' => 'int',
		'usedCount' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'copoun',
		'discountType',
		'copounValue',
		'copounFor',
		'copountDetails',
		'startDate',
		'endDate',
		'allowedCount',
		'usedCount',
		'active'
	];
}
