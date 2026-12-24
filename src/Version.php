<?php

namespace Zapheus\Bridge\Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Version
{
    /**
     * @return boolean
     */
    public static function isVersion2()
    {
        $method = new \ReflectionMethod('Psr\Http\Message\MessageInterface', 'getProtocolVersion');

        return method_exists($method, 'hasReturnType') && $method->hasReturnType();
    }

    /**
     * @param string      $name
     * @param string|null $namespace
     *
     * @return void
     */
    public static function register($name, $namespace = null)
    {
        $ns = $namespace === null ? __NAMESPACE__ : $namespace;

        $num = static::isVersion2() ? '\V2' : '\V1';

        $alias = $ns . '\Psr' . $name;

        if (class_exists($alias, false))
        {
            return;
        }

        $orig = $ns . $num . '\\' . $name;

        class_alias($orig, $alias);
    }
}
