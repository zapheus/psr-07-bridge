<?php

namespace Zapheus\Bridge\Psr\Interop;

use Psr\Http\Message\UriInterface;
use Zapheus\Bridge\Psr\Uri as Psr;
use Zapheus\Contract\Http\Message\Uri as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Uri extends Psr implements UriInterface
{
    /**
     * Initializes the URI instance.
     *
     * @param \Zapheus\Contract\Http\Message\Uri $uri
     */
    public function __construct(Contract $uri)
    {
        $this->fragment = $uri->getFragment();

        $this->host = $uri->getHost();

        $this->path = $uri->getPath();

        $this->port = $uri->getPort();

        $this->query = $uri->getQuery();

        $this->scheme = $uri->getScheme();

        $this->uri = $uri->__toString();

        $this->user = $uri->getUserInfo();
    }
}
