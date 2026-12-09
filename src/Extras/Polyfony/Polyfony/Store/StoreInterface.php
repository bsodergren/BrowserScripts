<?php
/**
 * personal Website for Video files.
 */

namespace Polyfony\Store;

interface StoreInterface
{
    /**
     * Check whether the variable exists in the store.
     *
     * @param  string  $variable  the name of the variable to check existence of
     * @return bool if the variable exists or not
     */
    public static function has(
        string $variable,
    ): bool;

    /**
     * Store a variable for use.
     *
     * @param  string  $variable  the name of the variable to store
     * @param  mixed  $value  the data we wish to store
     * @param  bool  $overwrite  whether we are allowed to overwrite the variable
     * @return bool if we managed to store the variable
     */
    public static function put(
        string $variable,
        $value,
        bool $overwrite = false,
        ?int $lifetime = null,
    ): bool;

    /**
     * Return the variable's value from the store.
     *
     * @param  string  $variable  the name of the variable in the store
     * @return mixed
     */
    public static function get(
        string $variable,
    );

    /**
     * Remove the variable in the store.
     *
     * @param  string  $variable  the name of the variable to remove
     * @return bool if the variable was removed successfully
     */
    public static function remove(
        string $variable,
    ): bool;
}
