<?php

namespace Zapheus\Bridge\Psr\Interop\V2;

use Zapheus\Bridge\Psr\Stream as Psr;

/**
 * NOTE: This stream is a read-only stream since it cannot
 * return the resource from the stream of Zapheus. Thus,
 * methods such as "getMetadata", "getSize", "eof", "seek",
 * and "tell" will not be utilized in this class. It can
 * write but only using the implemented Zapheus stream.
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Stream extends Psr
{
    /**
     * @var \Zapheus\Contract\Http\Message\Stream
     */
    protected $zapheus;

    /**
     * Closes the stream and any underlying resources.
     *
     * @return void
     */
    public function close(): void
    {
        $this->zapheus->close();
    }

    /**
     * Returns the remaining contents in a string
     *
     * @return string
     * @throws \RuntimeException
     */
    public function getContents(): string
    {
        return $this->zapheus->getContents();
    }

    /**
     * Reads data from the stream.
     *
     * @param integer $length
     *
     * @return string
     */
    public function read(int $length): string
    {
        return $this->zapheus->read($length);
    }

    /**
     * Seeks to the beginning of the stream.
     *
     * @return void
     * @throws \RuntimeException
     */
    public function rewind(): void
    {
        $this->zapheus->rewind();
    }

    /**
     * Writes data to the stream.
     *
     * @param string $string
     *
     * @return integer
     */
    public function write(string $string): int
    {
        return $this->zapheus->write($string);
    }
}
