<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Interview
 * 
 * @property int $id
 * @property string|null $videoId
 * @property string|null $TitleEn
 * @property string|null $TitleAr
 * @property Carbon|null $creationDate
 * @property int|null $viewsCount
 * @property string|null $subTitleEn
 * @property string|null $subTitleAr
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property string|null $videoAndroidLink
 * @property string|null $videoIosLink
 * @property string|null $coverImage
 *
 * @package App\Models
 */
class Interview extends Model
{
	protected $table = 'interviews';
	public $timestamps = false;

	protected $casts = [
		'creationDate' => 'datetime',
		'viewsCount' => 'int',
		'displayOrder' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'videoId',
		'TitleEn',
		'TitleAr',
		'creationDate',
		'viewsCount',
		'subTitleEn',
		'subTitleAr',
		'displayOrder',
		'active',
		'videoAndroidLink',
		'videoIosLink',
		'coverImage'
	];
}
