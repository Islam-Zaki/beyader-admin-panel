<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\PostComment;
use App\Models\User;

/**
 * Class Post
 * 
 * @property int $id
 * @property string|null $subject
 * @property string|null $postBody
 * @property int|null $userId
 * @property Carbon|null $publishDate
 * @property int|null $likesCount
 * @property int|null $commentsCount
 * @property bool|null $active
 * @property int|null $displayOrder
 * @property bool|null $type
 * @property string|null $lang
 * @property string|null $likes
 *
 * @package App\Models
 */
class Post extends Model
{
	protected $table = 'posts';
	public $timestamps = false;

	protected $casts = [
		'userId' => 'int',
		'publishDate' => 'datetime',
		'likesCount' => 'int',
		'commentsCount' => 'int',
		'active' => 'bool',
		'displayOrder' => 'int',
		'type' => 'bool'
	];

	protected $fillable = [
		'subject',
		'postBody',
		'userId',
		'publishDate',
		'likesCount',
		'commentsCount',
		'active',
		'displayOrder',
		'type',
		'lang',
		'likes'
	];
	public function postComments()
	{
		return $this->hasMany(PostComment::class, 'postId');
	}
	public function user()
	{
		return $this->belongsTo(User::class, 'userId');
	}
}
