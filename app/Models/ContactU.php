<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContactU
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $email
 * @property string|null $mobile
 * @property string|null $subject
 * @property string|null $body
 * @property Carbon|null $messageDate
 * @property bool|null $active
 *
 * @package App\Models
 */
class ContactU extends Model
{
	protected $table = 'contactUs';
	public $timestamps = false;

	protected $casts = [
		'messageDate' => 'datetime',
		'active' => 'bool'
	];

	protected $fillable = [
		'name',
		'email',
		'mobile',
		'subject',
		'body',
		'messageDate',
		'active'
	];
}
