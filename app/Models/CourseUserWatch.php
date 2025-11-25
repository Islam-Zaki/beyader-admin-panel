<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CourseUserWatch
 * 
 * @property int $id
 * @property int|null $userId
 * @property int|null $courseId
 * @property int|null $lessonId
 * @property Carbon|null $lastView
 * @property int|null $secondes
 *
 * @package App\Models
 */
class CourseUserWatch extends Model
{
	protected $table = 'courseUserWatch';
	public $timestamps = false;

	protected $casts = [
		'userId' => 'int',
		'courseId' => 'int',
		'lessonId' => 'int',
		'lastView' => 'datetime',
		'secondes' => 'int'
	];

	protected $fillable = [
		'userId',
		'courseId',
		'lessonId',
		'lastView',
		'secondes'
	];
}
