<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Notification
 * 
 * @property int $id
 * @property int|null $userId
 * @property int|null $userType
 * @property string|null $subject
 * @property string|null $body
 * @property Carbon|null $notificationDate
 * @property bool|null $type
 * @property int|null $detailsId
 * @property string|null $topic
 * @property string|null $lang
 *
 * @package App\Models
 */
class Notification extends Model
{
	protected $table = 'notifications';
	public $timestamps = false;

	protected $casts = [
		'userId' => 'int',
		'userType' => 'int',
		'notificationDate' => 'datetime',
		'type' => 'bool',
		'detailsId' => 'int'
	];

	protected $fillable = [
		'userId',
		'userType',
		'subject',
		'body',
		'notificationDate',
		'type',
		'detailsId',
		'topic',
		'lang'
	];
}
