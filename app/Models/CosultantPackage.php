<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CosultantPackage
 * 
 * @property int $id
 * @property string|null $titleEn
 * @property string|null $titleAr
 * @property string|null $descriptionEn
 * @property string|null $descriptionAr
 * @property int|null $fees
 * @property bool|null $active
 * @property int|null $displayOrder
 * @property int|null $consultantId
 * @property int|null $consultationsCount
 * @property bool|null $isDefault
 *
 * @package App\Models
 */
class CosultantPackage extends Model
{
	protected $table = 'cosultantPackages';
	public $timestamps = false;

	protected $casts = [
		'fees' => 'int',
		'active' => 'bool',
		'displayOrder' => 'int',
		'consultantId' => 'int',
		'consultationsCount' => 'int',
		'isDefault' => 'bool'
	];

	protected $fillable = [
		'titleEn',
		'titleAr',
		'descriptionEn',
		'descriptionAr',
		'fees',
		'active',
		'displayOrder',
		'consultantId',
		'consultationsCount',
		'isDefault'
	];
}
