<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Factory as Factory;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ResponseTest extends Psr\Testcase
{
    /**
     * @var \Zapheus\Http\Factory\Response
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $response = new Response(new Psr\Response);

        $this->self = new Factory\Response;

        $this->self->setResponse($response);
    }

    /**
     * @return void
     */
    public function test_passed_if_status_code_is_set()
    {
        $expect = 404;

        $factory = $this->self->withStatus($expect);

        $actual = $factory->make()->getStatusCode();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_reason_phrase_is_retrieved()
    {
        $expect = 'Proxy Authentication Required';

        $factory = $this->self->withStatus(407);

        $actual = $factory->make()->getReasonPhrase();

        $this->assertEquals($expect, $actual);
    }
}
