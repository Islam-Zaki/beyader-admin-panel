<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Country
 * 
 * @property int $id
 * @property string $title_shortcut
 * @property string|null $name_en
 * @property string|null $name_ar
 * @property string $phone_num
 * @property int|null $status
 * @property int|null $time_zone
 * @property string|null $currency_en
 * @property string|null $currency_ar
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property bool|null $delivery
 *
 * @package App\Models
 */
class Country extends Model
{
	protected $table = 'countries';

	protected $casts = [
		'status' => 'int',
		'time_zone' => 'int',
		'delivery' => 'bool'
	];

	protected $fillable = [
		'title_shortcut',
		'name_en',
		'name_ar',
		'phone_num',
		'status',
		'time_zone',
		'currency_en',
		'currency_ar',
		'delivery'
	];
}
