<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * The live database was created by hand with string ids and Indonesian
 * mirror columns (pertanyaan, kode_reservasi, ...), while the migrations
 * create integer ids and English columns only. Models using this trait
 * look at the real table and only write what it can hold, so the same code
 * works on the live database and on a fresh `php artisan migrate`.
 */
trait AdaptsToTableSchema
{
    private static array $tableColumns = [];

    private static array $stringKeys = [];

    public function getIncrementing()
    {
        return ! $this->usesStringKey();
    }

    public function getKeyType()
    {
        return $this->usesStringKey() ? 'string' : 'int';
    }

    protected function usesStringKey(): bool
    {
        $table = $this->getTable();
        if (! array_key_exists($table, self::$stringKeys)) {
            $type = strtolower((string) Schema::connection($this->getConnectionName())->getColumnType($table, $this->getKeyName()));
            self::$stringKeys[$table] = (bool) preg_match('/char|text|string|uuid/', $type);
        }

        return self::$stringKeys[$table];
    }

    protected function tableHasColumn(string $column): bool
    {
        $table = $this->getTable();
        self::$tableColumns[$table] ??= array_flip(Schema::connection($this->getConnectionName())->getColumnListing($table));

        return isset(self::$tableColumns[$table][$column]);
    }

    /** Give string-keyed tables a readable id such as "faq-1787481292-ab12cd". */
    protected function assignStringKey(string $prefix, int $length = 6): void
    {
        if ($this->usesStringKey() && empty($this->getKey())) {
            $this->setAttribute($this->getKeyName(), $prefix.'-'.time().'-'.Str::random($length));
        }
    }

    /**
     * Keep each [english => legacy] pair in step, then drop any attribute
     * whose column does not exist in this table.
     */
    protected function syncLegacyColumns(array $pairs, bool $creating): void
    {
        foreach ($pairs as $english => $legacy) {
            if ($creating && empty($this->{$english}) && ! empty($this->{$legacy})) {
                $this->{$english} = $this->{$legacy};
            }
            if (! empty($this->{$english})) {
                $this->{$legacy} = $this->{$english};
            }
        }

        foreach (array_keys($this->getAttributes()) as $attribute) {
            if (! $this->tableHasColumn($attribute)) {
                unset($this->attributes[$attribute]);
            }
        }
    }

    public static function flushTableSchemaCache(): void
    {
        self::$tableColumns = [];
        self::$stringKeys = [];
    }
}
