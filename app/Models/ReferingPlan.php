<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReferingPlan
 * 
 * @property int $id
 * @property string|null $TitleAr
 * @property string|null $TitleEn
 * @property string|null $subTitleAr
 * @property string|null $subTitleEn
 * @property int|null $friendsNumber
 * @property int|null $addedDays
 * @property int|null $displayOrder
 *
 * @package App\Models
 */
class ReferingPlan extends Model
{
	protected $table = 'referingPlans';
	public $timestamps = false;

	protected $casts = [
		'friendsNumber' => 'int',
		'addedDays' => 'int',
		'displayOrder' => 'int'
	];

	protected $fillable = [
		'TitleAr',
		'TitleEn',
		'subTitleAr',
		'subTitleEn',
		'friendsNumber',
		'addedDays',
		'displayOrder'
	];
}
