<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Academic;
use App\Models\Course;

/**
 * Class Consultant
 * 
 * @property int $id
 * @property string|null $nameEn
 * @property string|null $nameAr
 * @property string|null $bioEn
 * @property string|null $bioAr
 * @property string|null $subTitleEn
 * @property string|null $subTitleAr
 * @property Carbon|null $creationDate
 * @property int|null $displayOrder
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $image
 * @property string $cats
 * @property int $rate
 * @property int $totalRates
 * @property bool $active
 * @property string|null $password
 * @property int|null $commission
 * @property bool|null $enableZoom
 *
 * @package App\Models
 */
class Consultant extends Model
{
	protected $table = 'consultants';
	public $timestamps = false;

	protected $casts = [
		'creationDate' => 'datetime',
		'displayOrder' => 'int',
		'rate' => 'int',
		'totalRates' => 'int',
		'active' => 'bool',
		'commission' => 'int',
		'enableZoom' => 'bool'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'nameEn',
		'nameAr',
		'bioEn',
		'bioAr',
		'subTitleEn',
		'subTitleAr',
		'creationDate',
		'displayOrder',
		'email',
		'phone',
		'image',
		'cats',
		'rate',
		'totalRates',
		'active',
		'password',
		'commission',
		'enableZoom'
	];
	public function academics()
	{
		return $this->hasMany(Academic::class, 'consultantId');
	}
	public function courses()
	{
		return $this->hasMany(Course::class, 'consultantId');
	}
}
