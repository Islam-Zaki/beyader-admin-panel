<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\User;
use App\Traits\HasAcademicOwner;


/**
 * Class Review
 * 
 * @property int $id
 * @property int|null $courseId
 * @property int|null $userId
 * @property string|null $review
 * @property bool|null $rate
 * @property Carbon|null $reviewDate
 * @property bool|null $active
 *
 * @package App\Models
 */
class Review extends Model
{
	use HasAcademicOwner;
	protected $table = 'reviews';
	public $timestamps = false;

	protected $casts = [
		'courseId' => 'int',
		'userId' => 'int',
		'rate' => 'bool',
		'reviewDate' => 'datetime',
		'active' => 'bool'
	];

	protected $fillable = [
		'courseId',
		'userId',
		'review',
		'rate',
		'reviewDate',
		'active'
	];
	public function course()
	{
		return $this->belongsTo(Course::class, 'courseId');
	}
	public function user()
	{
		return $this->belongsTo(User::class, 'userId');
	}
}
