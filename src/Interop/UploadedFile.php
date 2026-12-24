<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\UploadedFile as Psr;
use Zapheus\Contract\Http\Message\File as Contract;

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
     * Initializes the uploaded file instance.
     *
     * @param \Zapheus\Contract\Http\Message\File $file
     */
    public function __construct(Contract $file)
    {
        $this->zapheus = $file;

        $this->error = $file->getError();

        $this->name = $file->getClientFilename();

        $this->size = $file->getSize();

        $this->media = $file->getClientMediaType();
    }

    /**
     * Retrieve a stream representing the uploaded file.
     *
     * @return \Psr\Http\Message\StreamInterface
     * @throws \RuntimeException
     */
    public function getStream()
    {
        return new Stream($this->zapheus->getStream());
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
