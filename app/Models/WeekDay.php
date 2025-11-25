<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class WeekDay
 * 
 * @property int $id
 * @property string|null $titleAr
 * @property string|null $titleEn
 * @property int|null $displayOrder
 * @property int|null $weekDay
 *
 * @package App\Models
 */
class WeekDay extends Model
{
	protected $table = 'weekDays';
	public $timestamps = false;

	protected $casts = [
		'displayOrder' => 'int',
		'weekDay' => 'int'
	];

	protected $fillable = [
		'titleAr',
		'titleEn',
		'displayOrder',
		'weekDay'
	];
}
