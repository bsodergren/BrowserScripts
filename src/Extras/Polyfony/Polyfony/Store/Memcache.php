<?php
/**
 * personal Website for Video files.
 */

namespace Polyfony\Store;

class Memcache implements StoreInterface
{
    /**
     * The reference to the Memcache server.
     *
     * @var \Memcache or \Memcached
     */
    private $_memcache;

    /**
     * Setup Memcache for storing data.
     *
     * @param  string  $server  whether we are using Memcache or Memcached
     * @param  string  $host  the location of the Memcache server
     * @param  string  $port  the port the Memcache server lives on
     *
     * @throws \Exception if passed an incorrect server
     */
    public static function setup($server, $host, $port)
    {
        // Sanity check: Make sure we have received a valid
        switch ($server) {
            case 'Memcache': self::$_memcache  = new \Memcache();
                break;
            case 'Memcached': self::$_memcache = new \Memcached();
                break;
            default: throw new \Exception("Unknown server {$server}.");
        }

        // Memcache instance created, add the server
        self::$_memcache->addServer($host, $port);
    }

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
        return (bool) self::$_memcache->get($variable);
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

        return self::$_memcache->set($variable, $value);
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
    public static function get(
        string $variable,
    ) {
        // If it exists, and we do not want to overwrite, then throw exception
        if (! self::has($variable)) {
            throw new \Exception("{$variable} does not exist in the store.");
        }

        return (bool) self::$_memcache->get($variable);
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
    public static function remove(
        string $variable,
    ): bool {
        // If it exists, and we do not want to overwrite, then throw exception
        if (! self::has($variable)) {
            throw new \Exception("{$variable} does not exist in the store.");
        }

        return (bool) self::$_memcache->delete($variable);
    }
}
