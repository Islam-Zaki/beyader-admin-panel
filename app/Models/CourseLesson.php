<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Traits\HasAcademicOwner;

/**
 * Class CourseLesson
 * 
 * @property int $id
 * @property int|null $courseId
 * @property string|null $titleEn
 * @property string|null $titleAr
 * @property string|null $videoId
 * @property string|null $soundId
 * @property string|null $file
 * @property int|null $minutes
 * @property int|null $parent
 * @property bool|null $subscriptionLevel
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property int|null $viewsCount
 * @property string|null $videoAndroidLink
 * @property string|null $videoIosLink
 * @property string|null $coverImage
 * @property string|null $soundFile
 * @property string|null $videoFile
 *
 * @package App\Models
 */
class CourseLesson extends Model
{
	use HasAcademicOwner;
	protected $table = 'courseLessons';
	public $timestamps = false;

	protected $casts = [
		'courseId' => 'int',
		'minutes' => 'int',
		'parent' => 'int',
		'subscriptionLevel' => 'bool',
		'displayOrder' => 'int',
		'active' => 'bool',
		'viewsCount' => 'int'
	];

	protected $fillable = [
		'courseId',
		'titleEn',
		'titleAr',
		'videoId',
		'soundId',
		'file',
		'minutes',
		'parent',
		'subscriptionLevel',
		'displayOrder',
		'active',
		'viewsCount',
		'videoAndroidLink',
		'videoIosLink',
		'coverImage',
		'soundFile',
		'videoFile'
	];

	public function course()
	{
		return $this->belongsTo(Course::class, 'courseId');
	}
}
