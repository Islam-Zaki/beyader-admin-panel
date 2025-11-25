<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Faq
 * 
 * @property int $id
 * @property string|null $questionAr
 * @property string|null $questionEn
 * @property string|null $answerAr
 * @property string|null $answerEn
 * @property bool|null $active
 * @property int|null $displayOrder
 *
 * @package App\Models
 */
class Faq extends Model
{
	protected $table = 'faq';
	public $timestamps = false;

	protected $casts = [
		'active' => 'bool',
		'displayOrder' => 'int'
	];

	protected $fillable = [
		'questionAr',
		'questionEn',
		'answerAr',
		'answerEn',
		'active',
		'displayOrder'
	];
}
