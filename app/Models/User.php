<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\Models\Subscription;
use App\Models\PostComment;

/**
 * Class User
 * 
 * @property int $id
 * @property string|null $firstName
 * @property string|null $lastName
 * @property string|null $email
 * @property int|null $subscriptionLevel
 * @property Carbon|null $creationDate
 * @property bool|null $active
 * @property bool|null $loginWay
 * @property string|null $image
 * @property Carbon|null $subscriptionEnd
 * @property string|null $favorites
 * @property string|null $interests
 * @property string|null $activeLang
 * @property string|null $deviceToken
 * @property string|null $countryIso
 * @property string|null $mobile
 * @property Carbon|null $lastAccess
 * @property string|null $favoritesConsultants
 * @property int|null $currentPlan
 * @property bool|null $socialType
 * @property string|null $socialId
 * @property string|null $referCode
 * @property int|null $referedCount
 * @property string|null $favoritesLessons
 * @property int|null $referdBy
 *
 * @package App\Models
 */
class User extends Model
{
	protected $table = 'users';
	public $timestamps = false;

	protected $casts = [
		'subscriptionLevel' => 'int',
		'creationDate' => 'datetime',
		'active' => 'bool',
		'loginWay' => 'bool',
		'subscriptionEnd' => 'datetime',
		'lastAccess' => 'datetime',
		'currentPlan' => 'int',
		'socialType' => 'bool',
		'referedCount' => 'int',
		'referdBy' => 'int'
	];

	protected $fillable = [
		'firstName',
		'lastName',
		'email',
		'subscriptionLevel',
		'creationDate',
		'active',
		'loginWay',
		'image',
		'subscriptionEnd',
		'favorites',
		'interests',
		'activeLang',
		'deviceToken',
		'countryIso',
		'mobile',
		'lastAccess',
		'favoritesConsultants',
		'currentPlan',
		'socialType',
		'socialId',
		'referCode',
		'referedCount',
		'favoritesLessons',
		'referdBy'
	];
	public function reviews()
	{
		return $this->hasMany(Review::class, 'userId');
	}
	public function subscriptions()
	{
		return $this->hasMany(Subscription::class, 'userId');
	}
	public function postComments()
	{
		return $this->hasMany(PostComment::class, 'userId');
	}
	
}
