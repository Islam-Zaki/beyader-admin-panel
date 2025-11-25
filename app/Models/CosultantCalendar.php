<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CosultantCalendar
 * 
 * @property int $id
 * @property int|null $consultantId
 * @property Carbon|null $dayDate
 * @property int|null $slotId
 * @property bool|null $open
 *
 * @package App\Models
 */
class CosultantCalendar extends Model
{
	protected $table = 'cosultantCalendar';
	public $timestamps = false;

	protected $casts = [
		'consultantId' => 'int',
		'dayDate' => 'datetime',
		'slotId' => 'int',
		'open' => 'bool'
	];

	protected $fillable = [
		'consultantId',
		'dayDate',
		'slotId',
		'open'
	];
}
