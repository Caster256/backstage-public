<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use OwenIt\Auditing\Models\Audit as AuditModel;

class Audit extends AuditModel
{
    /**
     * {@inheritDoc}
     */
    protected $table = 'audits';

    /**
     * {@inheritDoc}
     */
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public static function create(array $attributes = [])
    {
        if (
            isset($attributes['auditable_type'], $attributes['auditable_id']) &&
            class_exists($attributes['auditable_type'])
        ) {
            // 取得被稽核模型的實例
            $auditable = (new $attributes['auditable_type'])->newInstance();

            if ($auditable instanceof Model) {
                // 根據模型取得連線
                $connection = $auditable->getConnectionName();

                // 創建 Audit 實例
                $instance = new static($attributes);

                // 動態設定連線
                $instance->setConnection($connection);

                // 儲存紀錄
                $instance->save();
                // DB::connection($connection)
                //     ->table($instance->getTable())
                //     ->insert($instance->getAttributes());

                return $instance;
            }
        }

        // 若沒符合條件，則按預設方式處理
        return parent::create($attributes);
    }

    /**
     * {@inheritDoc}
     */
    public function getConnectionName()
    {
        if ($this->connection) {
            return $this->connection;
        }

        if ($this->auditable_type && class_exists($this->auditable_type)) {
            $auditableModel = app($this->auditable_type);
            if ($auditableModel instanceof Model) {
                return $auditableModel->getConnectionName();
            }
        }

        return parent::getConnectionName();
    }

    /**
     * {@inheritDoc}
     */
    public function getModified(bool $json = false, int $options = 0, int $depth = 512)
    {
        if (empty($this->data)) {
            $this->resolveData();
        }

        $modified = [];

        $auditable = app($this->auditable_type);

        if (!$auditable instanceof Model) {
            $auditable = null;
        }

        foreach ($this->modified as $key) {
            $attribute = substr($key, 4);
            $state = substr($key, 0, 3);

            $value = $this->getDataValue($key);
            $modified[$attribute][$state] = $value;

            if ($value instanceof DateTimeInterface) {
                $modified[$attribute][$state] = !is_null($auditable) ? $auditable->serializeDate($value) : $this->serializeDate($value);
            }
        }

        return $json ? json_encode($modified, $options, $depth) : $modified;
    }

    /**
     * {@inheritDoc}
     */
    public function getDataValue(string $key)
    {
        if (!array_key_exists($key, $this->data)) {
            return;
        }

        $value = $this->data[$key];

        // User value
        if ($this->user && Str::startsWith($key, 'user_')) {
            return $this->getFormattedValue($this->user, substr($key, 5), $value);
        }

        // Auditable value
        $auditable = app($this->auditable_type);

        if (!$auditable instanceof Model) {
            $auditable = null;
        }

        if ($auditable && Str::startsWith($key, ['new_', 'old_'])) {
            $attribute = substr($key, 4);

            $formattedValue = $this->getFormattedValue(
                $auditable,
                $attribute,
                $this->decodeAttributeValue($auditable, $attribute, $value)
            );

            return $formattedValue;
        }

        return $value;
    }
}
