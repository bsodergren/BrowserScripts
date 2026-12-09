<?php
/**
 * personal Website for Video files.
 */

namespace Polyfony\Store;

class Request implements StoreInterface
{
    /**
     * A store for all the variables set.
     *
     * @var array
     *
     * @static
     */
    public static $_store;

    /**
     * Check whether the variable exists in the store.
     *
     * @param  string  $variable  the name of the variable to check existence of
     * @return bool if the variable exists or not
     *
     * @static
     */
    public static function has(string $variable): bool
    {
        return isset(self::$_store[$variable]);
    }

    /**
     * Store a variable for use.
     *
     * @param  string  $variable  the name of the variable to store
     * @param  mixed  $value  the data we wish to store
     * @param  bool  $overwrite  whether we are allowed to overwrite the variable
     * @return bool if we managed to store the variable
     *
     * @throws Exception if the variable already exists when we try not to overwrite it
     *
     * @static
     */
    public static function put(
        string $variable,
        $value,
        bool $overwrite = false,
        ?int $lifetime = null,
    ): bool {
        // If it exists, and we do not want to overwrite, then throw exception
        if (self::has($variable) && ! $overwrite) {
            throw new \Exception("{$variable} already exists in the store.");
        }

        self::$_store[$variable] = $value;

        return self::has($variable);
    }

    /**
     * Return the variable's value from the store.
     *
     * @param  string  $variable  the name of the variable in the store
     * @return mixed
     *
     * @throws Exception if the variable does not exist
     *
     * @static
     */
    public static function get(string $variable)
    {
        // If it exists, and we do not want to overwrite, then throw exception
        if (! self::has($variable)) {
            throw new \Exception("{$variable} does not exist in the store.");
        }

        return self::$_store[$variable];
    }

    /**
     * Remove the variable in the store.
     *
     * @param  string  $variable  the name of the variable to remove
     * @return bool if the variable was removed successfully
     *
     * @throws Exception if the variable does not exist
     *
     * @static
     */
    public static function remove(string $variable): bool
    {
        // If it exists, and we do not want to overwrite, then throw exception
        if (! self::has($variable)) {
            throw new \Exception("{$variable} does not exist in the store.");
        }

        // Unset the variable
        unset(self::$_store[$variable]);

        // Was it removed
        return ! self::has($variable);
    }
}
