<?php

namespace Zapheus\Bridge\Psr\Interop\V1;

use Zapheus\Bridge\Psr\Interop\Stream as HttpStream;
use Zapheus\Bridge\Psr\UploadedFile as Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UploadedFile extends Psr
{
    /**
     * @var \Zapheus\Contract\Http\Message\File
     */
    protected $zapheus;

    /**
     * Retrieve a stream representing the uploaded file.
     *
     * @return \Psr\Http\Message\StreamInterface
     * @throws \RuntimeException
     */
    public function getStream()
    {
        return new HttpStream($this->zapheus->getStream());
    }

    /**
     * Move the uploaded file to a new location.
     *
     * @param string $target
     *
     * @return void
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     */
    public function moveTo($target)
    {
        $this->zapheus->moveTo($target);
    }
}
