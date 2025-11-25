<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class FixedPage
 * 
 * @property int $id
 * @property string|null $pageAr
 * @property string|null $pageEn
 * @property string|null $titleAr
 * @property string|null $titleEn
 * @property string|null $type
 *
 * @package App\Models
 */
class FixedPage extends Model
{
	protected $table = 'fixedPages';
	public $timestamps = false;

	protected $fillable = [
		'pageAr',
		'pageEn',
		'titleAr',
		'titleEn',
		'type'
	];
}
