<?php

namespace App\Models;

use App\Enums\Common\Gender;
use App\Enums\Communication\Method as CommunicationMethod;
use App\Notifications\Verification\VerifyNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\Database\Eloquent\CommunicationTrait;
use App\Traits\Database\Eloquent\HasCrossDatabaseRelationshipsTrait;
use App\Traits\Notifications\NotifiableTrait;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\HasApiTokens;
use Mattiverse\Userstamps\Traits\Userstamps;
use ParagonIE\CipherSweet\BlindIndex;
use ParagonIE\CipherSweet\EncryptedRow;
use Spatie\LaravelCipherSweet\Concerns\UsesCipherSweet;
use Spatie\LaravelCipherSweet\Contracts\CipherSweetEncrypted;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable as AuditableInterface;
use Spatie\Permission\Contracts\Permission as PermissionContract;
use Spatie\Permission\Traits\HasRoles;

#[Hidden(['re486', 'remember_token'])]
class User extends Authenticatable implements CipherSweetEncrypted, MustVerifyEmail, AuditableInterface
{
    /** @use HasFactory<UserFactory> */
    use CommunicationTrait;
    use HasApiTokens;
    use HasCrossDatabaseRelationshipsTrait;
    use HasFactory;
    use HasRoles;
    use NotifiableTrait;
    use Userstamps;
    use UsesCipherSweet;
    use AuditableTrait;

    /**
     * {@inheritDoc}
     */
    protected $connection = 'mysql';

    /**
     * {@inheritDoc}
     */
    protected $table ='users';

    /**
     * {@inheritDoc}
     */
    protected $guarded = [];

    /**
     * {@inheritDoc}
     */
    protected $auditInclude = [
        'account',
        'gender',
        'birth',
        'enable_date',
        'disable_date',
        'current_tenant_id',
        'is_enabled',
        'is_super_admin',
        'remark',
    ];

    /**
     * {@inheritDoc}
     */
    protected $auditEvents = [
        'created',
        'updated',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            're486' => 'hashed',
            'birth' => 'immutable_date',
            'gender' => Gender::class,
            'enable_date' => 'immutable_date',
            'disable_date' => 'immutable_date',
            'is_enabled' => 'boolean',
            'is_super_admin' => 'boolean',
            'otp_secret' => 'encrypted',
        ];
    }

    /**
     * 設定 permission 用的 auth guard
     */
    public function guardName()
    {
        return 'api';
    }

    /**
     * Mutator: full_name
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function fullName() : Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => "{$attributes['name']}",
        );
    }

    /**
     * Encrypted Fields
     *
     * Each column that should be encrypted should be added below. Each column
     * in the migration should be a `text` type to store the encrypted value.
     *
     * ```
     * ->addField('column_name')
     * ->addBooleanField('column_name')
     * ->addIntegerField('column_name')
     * ->addTextField('column_name')
     * ```
     *
     * Optional Fields
     *
     * These do not encrypt when NULL is provided as a value.
     * Instead, they become an unencrypted NULL.
     *
     * ```
     * ->addOptionalTextField('column_name')
     * ->addOptionalBooleanField('column_name')
     * ->addOptionalFloatField('column_name')
     * ->addOptionalIntegerField('column_name')
     * ```
     *
     * A JSON array can be encrypted as long as the key structure is defined in
     * a field map. See the docs for details on defining field maps.
     *
     * ```
     * ->addJsonField('column_name', $fieldMap)
     * ```
     *
     * Each field that should be searchable using an exact match needs to be
     * added as a blind index. Partial search is not supported. See the docs
     * for details on bit sizes and how to use compound indexes.
     *
     * ```
     * ->addBlindIndex('column_name', new BlindIndex('column_name_index'))
     * ```
     *
     * @see https://github.com/spatie/laravel-ciphersweet
     * @see https://ciphersweet.paragonie.com/
     * @see https://ciphersweet.paragonie.com/php/blind-index-planning
     * @see https://github.com/paragonie/ciphersweet/blob/master/src/EncryptedRow.php
     *
     * @param EncryptedRow $encryptedRow
     *
     * @return void
     */
    public static function configureCipherSweet(EncryptedRow $encryptedRow) : void
    {
        // 測試用
        // if (app()->environment('local', 'testing')) {
        //     return; // 跳過 CipherSweet 配置，等於禁用加密
        // }

        $encryptedRow
            ->addField('name')
            ->addBlindIndex(
                'name',
                new BlindIndex('name_index'),
            );
    }

    /**
     * Find the user instance for the given username.
     *
     * @param string $username
     * @return User|null
     */
    public function findForPassport(string $username) : ?User
    {
        return $this->where('account', $username)->first();
    }

    /**
     * Validate the password of the user for the Passport password grant.
     *
     * @param string $password
     * @return bool
     */
    public function validateForPassportPasswordGrant(string $password) : bool
    {
        return Hash::check($password, $this->re486);
    }

    /**
     * 取得要通知的 email
     */
    public function findEmailForNotification(Notification $notification) : ?string
    {
        return $this->account;

        // return $this
        //     ->communications()
        //     ->where('method', CommunicationMethod::EMAIL)
        //     ->primary()
        //     ->when(! $notification instanceof VerifyNotification, function ($query) {
        //         $query->verified();
        //     })
        //     ->first()
        //     ?->identifier ?? $this->account;
    }

    /**
     * Route notifications for the mail channel.
     *
     * @param \Illuminate\Notifications\Notification $notification
     * @return array|string|null
     */
    public function routeNotificationForMail(Notification $notification) : array|string|null
    {
        $email = $this->findEmailForNotification($notification);

        if (is_null($email)) {
            return null;
        }

        return [$email => $this->name];
    }

    /**
     * scope a query to search
     *
     * 模糊搜尋帳號、姓名、性別、生日，符合任一關鍵字的任一欄位即可。
     * name 為加密欄位無法模糊搜尋，改用 name_sortable。
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string ...$values
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch(Builder $query, string ...$values): Builder
    {
        $keywords = collect($values)->filter(fn (string $value) => filled($value));

        return $query->where(function (Builder $query) use ($keywords) {
            foreach ($keywords as $keyword) {
                // 跳脫 LIKE 的萬用字元
                $escaped = addcslashes($keyword, '%_\\');
                $birth = str_replace('/', '-', $escaped);

                $query
                    ->orWhere('account', 'LIKE', "%{$escaped}%")
                    ->orWhere('name_sortable', 'LIKE', "%{$escaped}%")
                    ->orWhere('birth', 'LIKE', "%{$birth}%")
                    ->orWhereIn('gender', Gender::searchValue($keyword));
            }
        });
    }

    /**
     * Relationship: password_histories
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function passwordHistories() : MorphMany
    {
        return $this->morphMany(PasswordHistory::class, 'model');
    }

    /**
     * 關聯 access_logs
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function accessLogs() : MorphMany
    {
        return $this->morphMany(AccessLog::class, 'model');
    }

    /**
     * 取得角色帶來的權限，停用的角色不給予權限
     *
     * @return Collection<int, Permission>
     */
    public function getPermissionsViaRoles(): Collection
    {
        return $this->loadMissing('roles.permissions')
            ->roles
            ->where('is_enabled', true)
            ->flatMap(fn (Role $role) => $role->permissions)
            ->unique('id')
            ->values();
    }

    /**
     * 是否透過角色擁有權限，停用的角色不給予權限
     */
    protected function hasPermissionViaRole(PermissionContract $permission): bool
    {
        return $this->loadMissing('roles')
            ->roles
            ->where('is_enabled', true)
            ->intersect($permission->roles)
            ->isNotEmpty();
    }
}
