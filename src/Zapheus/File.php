<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Psr\Http\Message\UploadedFileInterface;
use Zapheus\Contract\Http\Message\File as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class File implements Contract
{
    /**
     * @var \Psr\Http\Message\UploadedFileInterface
     */
    protected $psr;

    /**
     * Initializes the uploaded file instance.
     *
     * @param \Psr\Http\Message\UploadedFileInterface $file
     */
    public function __construct(UploadedFileInterface $file)
    {
        $this->psr = $file;
    }

    /**
     * Retrieve a stream representing the uploaded file.
     *
     * @return \Zapheus\Contract\Http\Message\Stream
     * @throws \RuntimeException
     */
    public function getStream()
    {
        return new Stream($this->psr->getStream());
    }

    /**
     * Move the uploaded file to a new location.
     *
     * @param string $targetPath
     *
     * @return void
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     */
    public function moveTo($targetPath)
    {
        $this->psr->moveTo($targetPath);
    }

    /**
     * Retrieve the file size.
     *
     * @return integer|null
     */
    public function getSize()
    {
        return $this->psr->getSize();
    }

    /**
     * Retrieve the error associated with the uploaded file.
     *
     * @return integer
     */
    public function getError()
    {
        return $this->psr->getError();
    }

    /**
     * Retrieve the filename sent by the client.
     *
     * @return string|null
     */
    public function getClientFilename()
    {
        return $this->psr->getClientFilename();
    }

    /**
     * Retrieve the media type sent by the client.
     *
     * @return string|null
     */
    public function getClientMediaType()
    {
        return $this->psr->getClientMediaType();
    }
}
