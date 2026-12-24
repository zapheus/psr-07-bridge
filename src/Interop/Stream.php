<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\Version;
use Zapheus\Contract\Http\Message\Stream as Contract;

Version::register('Stream', __NAMESPACE__);

/**
 * NOTE: This stream is a read-only stream since it cannot
 * return the resource from the stream of Zapheus. Thus,
 * methods such as "getMetadata", "getSize", "eof", "seek",
 * and "tell" will not be utilized in this class. It can
 * write but only using the implemented Zapheus stream.
 *
 * @property \Zapheus\Contract\Http\Message\Stream $zapheus
 *
 * @method string  getContents()
 * @method string  read(integer $length)
 * @method integer write(string $string)
 * @method void    close()
 * @method void    rewind()
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Stream extends PsrStream
{
    /**
     * Initializes the stream instance.
     *
     * @param \Zapheus\Contract\Http\Message\Stream $stream
     */
    public function __construct(Contract $stream)
    {
        $this->zapheus = $stream;

        parent::__construct();
    }
}
