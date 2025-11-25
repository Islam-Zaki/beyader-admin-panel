<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Month
 * 
 * @property int $id
 * @property string|null $monthName
 *
 * @package App\Models
 */
class Month extends Model
{
	protected $table = 'months';
	public $timestamps = false;

	protected $fillable = [
		'monthName'
	];
}
