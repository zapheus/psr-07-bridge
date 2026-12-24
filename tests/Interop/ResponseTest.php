<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Message as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ResponseTest extends Psr\Testcase
{
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $response = new Zapheus\Response;

        $this->self = new Response($response);
    }

    /**
     * @return void
     */
    public function test_passed_if_status_code_is_set()
    {
        $expect = 404;

        $response = $this->self->withStatus($expect);

        $actual = $response->getStatusCode();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_reason_phrase_is_retrieved()
    {
        $expect = 'Proxy Authentication Required';

        $response = $this->self->withStatus(407);

        $actual = $response->getReasonPhrase();

        $this->assertEquals($expect, $actual);
    }
}
