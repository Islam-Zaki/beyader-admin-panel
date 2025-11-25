<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Setting
 * 
 * @property int $id
 * @property string|null $email
 * @property string|null $mobile
 * @property string|null $whatsapp
 * @property string|null $instegram
 * @property string|null $facebook
 * @property string|null $twiteer
 * @property string|null $snap
 * @property string|null $livechat
 * @property string|null $appleStore
 * @property string|null $androidStore
 *
 * @package App\Models
 */
class Setting extends Model
{
	protected $table = 'settings';
	public $timestamps = false;

	protected $fillable = [
		'email',
		'mobile',
		'whatsapp',
		'instegram',
		'facebook',
		'twiteer',
		'snap',
		'livechat',
		'appleStore',
		'androidStore'
	];
}
