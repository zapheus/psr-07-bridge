<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr\Response as PsrResponse;
use Zapheus\Http\Message\Response as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Response extends Zapheus
{
    /**
     * Initializes the response instance.
     *
     * @param \Zapheus\Bridge\Psr\Response $response
     */
    public function __construct(PsrResponse $response)
    {
        $code = $response->getStatusCode();

        $headers = $response->getHeaders();

        $version = $response->getProtocolVersion();

        parent::__construct($code, $headers, $version);

        $this->setStream(new Stream($response->getBody()));
    }
}
