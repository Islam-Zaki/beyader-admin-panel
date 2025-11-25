<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Panel;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\AcademicOwner;


/**
 * Class Admin
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $email
 * @property string|null $password
 * @property string|null $privilages
 * @property int|null $type
 * @property string|null $deviceToken
 * @property Carbon|null $lastAccessDate
 * @property bool|null $active
 * @property string|null $activationCode
 * @property int|null $academyId
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Admin extends Authenticatable implements FilamentUser
{

    use Notifiable, HasRoles;
    protected $table = 'admins';

    protected $casts = [
        'type' => 'int',
        'lastAccessDate' => 'datetime',
        'active' => 'bool',
        'academyId' => 'int',
        'privilages' => 'json',

    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'privilages',
        'type',
        'deviceToken',
        'lastAccessDate',
        'active',
        'activationCode',
        'academyId',
        'remember_token',
        'academic_owner_id',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
    public function academicOwner()
    {
        return $this->belongsTo(AcademicOwner::class, 'academic_owner_id');
    }

    // public function hasPrivilege(string $group, string $permission): bool
    // {
    //     // The 'privilages' attribute is already a PHP array because of the 'json' cast
    //     $privileges = $this->privilages ?? [];

    //     foreach ($privileges as $privilegeGroup) {
    //         // Check if the navigationGroup key exists and matches the one we're looking for
    //         if (isset($privilegeGroup['navigationGroup']) && $privilegeGroup['navigationGroup'] === $group) {
    //             // Now check if the required permission is in the permissions array
    //             return in_array($permission, $privilegeGroup['permissions'] ?? []);
    //         }
    //     }

    //     return false;
    // }
}