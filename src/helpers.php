<?php

if (! function_exists('version')) {
    /**
     * Get the Version instance or the result of a specific method.
     *
     * @param string|null $method
     *
     * @return mixed
     *
     * @throws \InvalidArgumentException
     */
    function version($method = null)
    {
        $version = app('version');

        if (is_null($method)) {
            return $version;
        }

        if (! in_array($method, \Akaunting\Version\Version::$methods, true)) {
            throw new \InvalidArgumentException(sprintf('Version method [%s] is not supported.', $method));
        }

        return $version->$method();
    }
}
