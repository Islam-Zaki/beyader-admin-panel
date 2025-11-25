<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class City
 * 
 * @property int $id
 * @property int|null $countryId
 * @property string $nameEn
 * @property string|null $nameAr
 * @property bool|null $active
 *
 * @package App\Models
 */
class City extends Model
{
	protected $table = 'cities';
	public $timestamps = false;

	protected $casts = [
		'countryId' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'countryId',
		'nameEn',
		'nameAr',
		'active'
	];
}
