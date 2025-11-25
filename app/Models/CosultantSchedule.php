<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CosultantSchedule
 * 
 * @property int $id
 * @property int|null $consultantId
 * @property bool|null $dayNum
 * @property int|null $slotId
 * @property bool|null $open
 *
 * @package App\Models
 */
class CosultantSchedule extends Model
{
	protected $table = 'cosultantSchedule';
	public $timestamps = false;

	protected $casts = [
		'consultantId' => 'int',
		'dayNum' => 'bool',
		'slotId' => 'int',
		'open' => 'bool'
	];

	protected $fillable = [
		'consultantId',
		'dayNum',
		'slotId',
		'open'
	];
}
