<?php
/**
 * personal Website for Video files.
 */

namespace Polyfony\Store;

class Database implements StoreInterface
{
    public static function has(string $variable): bool
    {
        // if no variable is provieded
        if (! $variable) {
            // throw an exception by security to prevent accidental database operations
            \Polyfony\Exception('Variable name is missing');
        }

        // return the presence of that key
        return (bool)
            \Polyfony\Database::query()
                ->select(['key'])
                ->from('Store')
                ->where(['key' => $variable])
                ->execute();
    }

    public static function put(
        string $variable,
        $value,
        bool $overwrite = false,
        ?int $lifetime = null,
    ): bool {
        // do we have that variable
        $existing_variable = self::has($variable);
        // variable already exist in the store and we can override it
        if ($existing_variable && $overwrite) {
            return (bool)
                \Polyfony\Database::query()
                    ->update('Store')
                    ->set(['content' => serialize($value)])
                    ->where(['key' => $variable])
                    ->execute();
        }
        // variable already exists but we cannot override it
        elseif ($existing_variable) {
            // throw an exception
            throw new \Polyfony\Exception("{$variable} already exists in the store.");
        }
        // variable does not exist, we store it
        else {
            return (bool)
                \Polyfony\Database::query()
                    ->insert([
                        'key'		   => $variable,
                        'content'	=> serialize($value),
                    ])
                    ->into('Store')
                    ->execute();
        }

    }

    public static function get(string $variable)
    {
        // doesn't exist in the store
        if (! self::has($variable)) {
            // return false
            return false;
        }
        // retrieve from the database
        [$record] = \Polyfony\Database::query()
            ->select()
            ->from('Store')
            ->where(['key' => $variable])
            ->execute();

        // decode and return the content
        return unserialize($record->get('content', true));
    }

    public static function remove(string $variable): bool
    {
        // doesn't exist in the store
        if (! self::has($variable)) {
            // return false
            return false;
        }
        // remove the entry
        \Polyfony\Database::query()
            ->delete()
            ->from('Store')
            ->where(['key' => $variable])
            ->execute();

        // return opposite of presence of the object
        return ! self::has($variable);
    }
}
