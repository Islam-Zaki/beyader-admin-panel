<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DisplayBlock
 * 
 * @property int $id
 * @property string|null $page
 * @property string|null $block
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property string|null $titleAr
 * @property string|null $titleEn
 * @property string|null $filter
 * @property string|null $categoryId
 * @property string|null $subCategoryId
 * @property int|null $rowsLimit
 * @property bool|null $more
 *
 * @package App\Models
 */
class DisplayBlock extends Model
{
	protected $table = 'displayBlocks';
	public $timestamps = false;

	protected $casts = [
		'displayOrder' => 'int',
		'active' => 'bool',
		'rowsLimit' => 'int',
		'more' => 'bool'
	];

	protected $fillable = [
		'page',
		'block',
		'displayOrder',
		'active',
		'titleAr',
		'titleEn',
		'filter',
		'categoryId',
		'subCategoryId',
		'rowsLimit',
		'more'
	];
}
