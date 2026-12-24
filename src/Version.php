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
     * @param string $name
     *
     * @return void
     */
    public static function register($name)
    {
        $ns = __NAMESPACE__;

        $num = static::isVersion2() ? '\V2' : '\V1';

        $orig = $ns . $num . '\\' . $name;

        class_alias($orig, $ns . '\Psr' . $name);
    }
}
