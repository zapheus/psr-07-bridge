<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\Response as Psr;
use Zapheus\Contract\Http\Message\Response as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Response extends Psr
{
    /**
     * Initializes the response instance.
     *
     * @param \Zapheus\Contract\Http\Message\Response $response
     */
    public function __construct(Contract $response)
    {
        $body = new Stream($response->getBody());

        $code = $response->getStatusCode();

        $version = $response->getProtocolVersion();

        $headers = $response->getHeaders();

        parent::__construct($code, $body, $headers, $version);
    }
}
