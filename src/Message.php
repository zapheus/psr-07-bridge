<?php

namespace Zapheus\Bridge\Psr;

use Psr\Http\Message\MessageInterface;

Version::register('Message');

/**
 * @property \Psr\Http\Message\StreamInterface $body
 * @property array<string, string[]>           $headers
 * @property string                            $version
 *
 * @method \Psr\Http\Message\StreamInterface  getBody()
 * @method string[]                           getHeader(string $name)
 * @method string                             getHeaderLine(string $name)
 * @method array<string, string[]>            getHeaders()
 * @method string                             getProtocolVersion()
 * @method boolean                            hasHeader(string $name)
 * @method \Psr\Http\Message\MessageInterface withAddedHeader(string $name, $value)
 * @method \Psr\Http\Message\MessageInterface withBody(\Psr\Http\Message\StreamInterface $body)
 * @method \Psr\Http\Message\MessageInterface withHeader(string $name, $value)
 * @method \Psr\Http\Message\MessageInterface withoutHeader(string $name)
 * @method \Psr\Http\Message\MessageInterface withProtocolVersion(string $version)
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Message extends PsrMessage implements MessageInterface
{
}
