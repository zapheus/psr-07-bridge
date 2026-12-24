<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\Version;
use Zapheus\Contract\Http\Message\File as Contract;

Version::register('UploadedFile', __NAMESPACE__);

/**
 * @property \Zapheus\Contract\Http\Message\File $zapheus
 *
 * @method \Psr\Http\Message\StreamInterface getStream()
 * @method void                              moveTo(string $targetPath)
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UploadedFile extends PsrUploadedFile
{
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
}
