<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\AcademicLevel;
use App\Models\Consultant;
use App\Models\CourseLesson;
use App\Models\Review;
use App\Traits\HasAcademicOwner; 
use App\Models\Academic;


/**
 * Class Course
 * 
 * @property int $id
 * @property int|null $academicId
 * @property int|null $academyLevelId
 * @property string|null $categoryIds
 * @property string|null $tags
 * @property string|null $titleEn
 * @property string|null $titleAr
 * @property string|null $coverImage
 * @property string|null $descriptionEn
 * @property string|null $descriptionAr
 * @property int|null $lessonsCount
 * @property string|null $descriptionFile
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property int|null $viewsCount
 * @property Carbon|null $creationDate
 * @property string|null $subTitleEn
 * @property string|null $subTitleAr
 * @property int|null $rate
 * @property int|null $totalRates
 *
 * @package App\Models
 */
class Course extends Model
{
	use HasAcademicOwner; 

	protected $table = 'courses';
	public $timestamps = false;

	protected $casts = [
		'academicId' => 'int',
		'academyLevelId' => 'int',
		'lessonsCount' => 'int',
		'displayOrder' => 'int',
		'active' => 'bool',
		'viewsCount' => 'int',
		'creationDate' => 'datetime',
		'rate' => 'int',
		'totalRates' => 'int'
	];

	protected $fillable = [
		'academicId',
		'academyLevelId',
		'categoryIds',
		'tags',
		'titleEn',
		'titleAr',
		'coverImage',
		'descriptionEn',
		'descriptionAr',
		'lessonsCount',
		'descriptionFile',
		'displayOrder',
		'active',
		'viewsCount',
		'creationDate',
		'subTitleEn',
		'subTitleAr',
		'rate',
		'totalRates'
	];

	public function academicLevel()
	{
		return $this->belongsTo(AcademicLevel::class, 'academyLevelId');
	}
	public function consultant()
	{
		return $this-> belongsTo(Consultant::class, 'consultantId');
	}
	public function courseLessons()
	{
		return $this->hasMany(CourseLesson::class, 'courseId');
	}
	public function reviews()
	{
		return $this->hasMany(Review::class, 'courseId');
	}
	public function academic()
	{
		return $this->belongsTo(Academic::class, 'academicId');
	}
}
