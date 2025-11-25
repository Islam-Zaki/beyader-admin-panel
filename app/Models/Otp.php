<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Otp
 * 
 * @property int $id
 * @property string|null $email
 * @property string|null $otp
 * @property Carbon|null $otpValid
 *
 * @package App\Models
 */
class Otp extends Model
{
	protected $table = 'otp';
	public $timestamps = false;

	protected $casts = [
		'otpValid' => 'datetime'
	];

	protected $fillable = [
		'email',
		'otp',
		'otpValid'
	];
}
