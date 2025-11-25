<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Consultant;
use App\Models\AcademicLevel;
use App\Models\Subscription;
use App\Models\AcademicOwner;
use App\Models\Course;

/**
 * Class Academic
 * 
 * @property int $id
 * @property int|null $academicOwnerId
 * @property string|null $nameEn
 * @property string|null $nameAr
 * @property string|null $image
 * @property string|null $contentsAr
 * @property string|null $contentsEn
 * @property bool|null $active
 * @property int|null $displayOrder
 * @property float|null $allLevelsPrice
 * @property string|null $google_product_id
 * @property string|null $apple_product_id
 * @property int|null $rate
 * @property int|null $totalRates
 * @property string|null $videoAndroidLink
 * @property string|null $videoIosLink
 *
 * @package App\Models
 */
class Academic extends Model
{
	protected $table = 'academics';
	public $timestamps = false;

	protected $casts = [
		'academicOwnerId' => 'int',
		'active' => 'bool',
		'displayOrder' => 'int',
		'allLevelsPrice' => 'float',
		'rate' => 'int',
		'totalRates' => 'int'
	];

	protected $fillable = [
		'academicOwnerId',
		'nameEn',
		'nameAr',
		'image',
		'contentsAr',
		'contentsEn',
		'active',
		'displayOrder',
		'allLevelsPrice',
		'google_product_id',
		'apple_product_id',
		'rate',
		'totalRates',
		'videoAndroidLink',
		'videoIosLink'
	];

	public function consultant()
	{
		return $this->belongsTo(Consultant::class, 'consultantId');
	}

	public function academicLevels()
	{
		return $this->hasMany(AcademicLevel::class, 'academicId');
	}
	public function subscriptions()
	{
		return $this->hasMany(Subscription::class, 'academicId');
	}
	public function academicOwner()
	{
		return $this->belongsTo(AcademicOwner::class, 'academicOwnerId');
	}
	public function courses()
	{
		return $this->hasMany(Course::class, 'academicId');
	}

}
