<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Banner
 * 
 * @property int $id
 * @property string|null $title
 * @property bool|null $type
 * @property int|null $page
 * @property bool|null $size
 * @property string|null $detailsPage
 * @property int|null $detailsId
 * @property string|null $image
 * @property string|null $bigImage
 * @property int|null $views
 * @property Carbon|null $startDate
 * @property Carbon|null $endDate
 * @property int|null $displayOrder
 * @property string|null $url
 * @property bool|null $active
 *
 * @package App\Models
 */
class Banner extends Model
{
	protected $table = 'banners';
	public $timestamps = false;

	protected $casts = [
		'type' => 'bool',
		'page' => 'int',
		'size' => 'bool',
		'detailsId' => 'int',
		'views' => 'int',
		'startDate' => 'datetime',
		'endDate' => 'datetime',
		'displayOrder' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'title',
		'type',
		'page',
		'size',
		'detailsPage',
		'detailsId',
		'image',
		'bigImage',
		'views',
		'startDate',
		'endDate',
		'displayOrder',
		'url',
		'active'
	];
}
