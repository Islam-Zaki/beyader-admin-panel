<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Category
 * 
 * @property int $id
 * @property string|null $titleEn
 * @property string|null $titleAr
 * @property string|null $descriptionEn
 * @property string|null $descriptionAr
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property int|null $parentId
 * @property bool|null $type
 *
 * @package App\Models
 */
class Category extends Model
{
	protected $table = 'categories';
	public $timestamps = false;

	protected $casts = [
		'displayOrder' => 'int',
		'active' => 'bool',
		'parentId' => 'int',
		'type' => 'bool'
	];

	protected $fillable = [
		'titleEn',
		'titleAr',
		'descriptionEn',
		'descriptionAr',
		'displayOrder',
		'active',
		'parentId',
		'type'
	];
}
