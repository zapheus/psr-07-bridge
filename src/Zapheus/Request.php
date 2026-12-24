<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr\ServerRequest as PsrRequest;
use Zapheus\Http\Message\Request as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Request extends Zapheus
{
    /**
     * Initializes the server request instance.
     *
     * @param \Zapheus\Bridge\Psr\ServerRequest $request
     */
    public function __construct(PsrRequest $request)
    {
        $method = $request->getMethod();

        $target = $request->getRequestTarget();

        $server = $request->getServerParams();

        $cookies = $request->getCookieParams();

        $data = $request->getParsedBody();

        $data = is_array($data) ? $data : array();

        $files = $this->uploaded($request);

        $queries = $request->getQueryParams();

        $attributes = $request->getAttributes();

        $headers = $request->getHeaders();

        $version = $request->getProtocolVersion();

        parent::__construct($method, $target, $server, $cookies, $data, $files, $queries, $attributes, $headers, $version);

        $this->setUri(new Uri($request->getUri()));

        $this->setStream(new Stream($request->getBody()));
    }

    /**
     * Returns an array of uploaded files.
     *
     * @param \Zapheus\Bridge\Psr\ServerRequest $request
     *
     * @return array<string, \Zapheus\Contract\Http\Message\File[]>
     */
    protected function uploaded(PsrRequest $request)
    {
        list($items, $uploaded) = array(array(), array());

        $items = $request->getUploadedFiles();

        foreach ($items as $key => $files)
        {
            $uploaded[$key] = array();

            foreach ($files as $file)
            {
                array_push($uploaded[$key], new File($file));
            }
        }

        return $uploaded;
    }
}
