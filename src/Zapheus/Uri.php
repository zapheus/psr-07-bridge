<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Psr\Http\Message\UriInterface;
use Zapheus\Http\Message\Uri as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Uri extends Zapheus
{
    /**
     * Initializes the URI instance.
     *
     * @param \Psr\Http\Message\UriInterface $uri
     */
    public function __construct(UriInterface $uri)
    {
        parent::__construct($uri->__toString());
    }
}
