<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\ServerRequest as Psr;
use Zapheus\Contract\Http\Message\Request as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ServerRequest extends Psr
{
    /**
     * Initializes the server request instance.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     */
    public function __construct(Contract $request)
    {
        $server = $request->getServerParams();

        $cookies = $request->getCookieParams();

        parent::__construct($server, $cookies, $request->getQueryParams());

        $this->headers = $request->getHeaders();

        $this->version = $request->getProtocolVersion();

        $this->data = $request->getParsedBody();

        $this->attributes = $request->getAttributes();

        $this->uri = new Uri($request->getUri());

        $this->body = new Stream($request->getBody());

        $this->uploaded = $this->uploaded($request);
    }

    /**
     * Returns an array of global variables.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return array<string, \Zapheus\Bridge\Psr\Interop\UploadedFile[]>
     */
    protected function uploaded(Contract $request)
    {
        list($items, $uploaded) = array($request->getUploadedFiles(), array());

        foreach ($items as $key => $files)
        {
            $uploaded[$key] = array();

            foreach ($files as $file)
            {
                array_push($uploaded[$key], new UploadedFile($file));
            }
        }

        return $uploaded;
    }
}
