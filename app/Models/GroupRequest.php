<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class GroupRequest
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $email
 * @property string|null $company
 * @property string|null $mobile
 * @property Carbon|null $requestDate
 *
 * @package App\Models
 */
class GroupRequest extends Model
{
	protected $table = 'groupRequests';
	public $timestamps = false;

	protected $casts = [
		'requestDate' => 'datetime'
	];

	protected $fillable = [
		'name',
		'email',
		'company',
		'mobile',
		'requestDate'
	];
}
