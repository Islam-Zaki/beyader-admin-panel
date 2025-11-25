<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Academic;
use App\Models\Course;
use App\Traits\HasAcademicOwner;


/**
 * Class AcademicLevel
 * 
 * @property int $id
 * @property int|null $academicId
 * @property string|null $nameEn
 * @property string|null $nameAr
 * @property int|null $displayOrder
 * @property float|null $levelPrice
 * @property bool|null $rate
 * @property int|null $rateCount
 * @property bool|null $active
 * @property string|null $google_product_id
 * @property string|null $apple_product_id
 * @property string|null $levelDescriptionAr
 * @property string|null $levelDescriptionEn
 *
 * @package App\Models
 */
class AcademicLevel extends Model
{

	use HasAcademicOwner;
	protected $table = 'academicLevels';
	public $timestamps = false;

	protected $casts = [
		'academicId' => 'int',
		'displayOrder' => 'int',
		'levelPrice' => 'float',
		'rate' => 'bool',
		'rateCount' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'academicId',
		'nameEn',
		'nameAr',
		'displayOrder',
		'levelPrice',
		'rate',
		'rateCount',
		'active',
		'google_product_id',
		'apple_product_id',
		'levelDescriptionAr',
		'levelDescriptionEn'
	];

	public function academic()
	{
		return $this->belongsTo(Academic::class, 'academicId');
	}
	public function courses()
	{
		return $this->hasMany(Course::class, 'academyLevelId');
	}
	public function subscriptions()
	{
		return $this->hasMany(Subscription::class, 'academicLevelId');
	}
}
