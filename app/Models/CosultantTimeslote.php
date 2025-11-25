<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CosultantTimeslote
 * 
 * @property int $id
 * @property string|null $title
 * @property int|null $from
 * @property int|null $to
 * @property string|null $startTime
 *
 * @package App\Models
 */
class CosultantTimeslote extends Model
{
	protected $table = 'cosultantTimeslotes';
	public $timestamps = false;

	protected $casts = [
		'from' => 'int',
		'to' => 'int'
	];

	protected $fillable = [
		'title',
		'from',
		'to',
		'startTime'
	];
}
