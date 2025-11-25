<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class InterviewUserWatch
 * 
 * @property int $id
 * @property int|null $userId
 * @property int|null $interviewId
 * @property Carbon|null $lastView
 * @property int|null $secondes
 *
 * @package App\Models
 */
class InterviewUserWatch extends Model
{
	protected $table = 'interviewUserWatch';
	public $timestamps = false;

	protected $casts = [
		'userId' => 'int',
		'interviewId' => 'int',
		'lastView' => 'datetime',
		'secondes' => 'int'
	];

	protected $fillable = [
		'userId',
		'interviewId',
		'lastView',
		'secondes'
	];
}
