<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Podcast
 * 
 * @property int $id
 * @property string|null $playlistTitleAr
 * @property string|null $playlistTitleEn
 * @property string|null $channelId
 * @property string|null $playlistId
 * @property string|null $playListCoverImage
 * @property int|null $displayOrder
 * @property bool|null $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Podcast extends Model
{
	protected $table = 'podcasts';

	protected $casts = [
		'displayOrder' => 'int',
		'active' => 'bool'
	];

	protected $fillable = [
		'playlistTitleAr',
		'playlistTitleEn',
		'channelId',
		'playlistId',
		'playListCoverImage',
		'displayOrder',
		'active'
	];
}
