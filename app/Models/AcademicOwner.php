<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Academic;

/**
 * Class AcademicOwner
 * 
 * @property int $id
 * @property string|null $nameEn
 * @property string|null $nameAr
 * @property string|null $bioEn
 * @property string|null $bioAr
 * @property Carbon|null $creationDate
 * @property int|null $displayOrder
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $web
 * @property string|null $image
 * @property bool $active
 * @property string|null $password
 * @property int|null $commission
 *
 * @package App\Models
 */
class AcademicOwner extends Model
{
	protected $table = 'academicOwners';
	public $timestamps = false;

	protected $casts = [
		'creationDate' => 'datetime',
		'displayOrder' => 'int',
		'active' => 'bool',
		'commission' => 'int'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'nameEn',
		'nameAr',
		'bioEn',
		'bioAr',
		'creationDate',
		'displayOrder',
		'email',
		'phone',
		'web',
		'image',
		'active',
		'password',
		'commission'
	];
	public function academics()
	{
		return $this->hasMany(Academic::class, 'academicOwnerId');
	}
}
