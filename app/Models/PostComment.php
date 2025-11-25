<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;
use App\Models\User;

/**
 * Class PostComment
 * 
 * @property int $id
 * @property int|null $postId
 * @property int|null $userId
 * @property string|null $comment
 * @property bool|null $active
 * @property Carbon|null $publishDate
 * @property string|null $lang
 * @property int|null $displayOrder
 *
 * @package App\Models
 */
class PostComment extends Model
{
	protected $table = 'postComments';
	public $timestamps = false;

	protected $casts = [
		'postId' => 'int',
		'userId' => 'int',
		'active' => 'bool',
		'publishDate' => 'datetime',
		'displayOrder' => 'int'
	];

	protected $fillable = [
		'postId',
		'userId',
		'comment',
		'active',
		'publishDate',
		'lang',
		'displayOrder'
	];
	public function post()
	{
		return $this->belongsTo(Post::class, 'postId');
	}
	public function user()
	{
		return $this->belongsTo(User::class, 'userId');
	}
}
