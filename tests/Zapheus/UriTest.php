<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr as Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UriTest extends Psr\Testcase
{
    /**
     * @var \Psr\Http\Message\UriInterface
     */
    protected $psr;

    /**
     * @var \Zapheus\Contract\Http\Message\Uri
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $url = 'https://me@roug.in:400/about#test';

        $psr = new Psr\Uri($url);

        $this->self = new Uri($this->psr = $psr);
    }

    /**
     * @return void
     */
    public function test_passed_if_to_string_returns_uri()
    {
        $expect = 'https://me@roug.in:400/about#test';

        $this->assertEquals($expect, $this->self->__toString());
    }

    /**
     * @return void
     */
    public function test_passed_if_authority_is_retrieved()
    {
        $expect = 'me@roug.in:400';

        $actual = $this->self->getAuthority();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_fragment_is_retrieved()
    {
        $expect = $this->psr->getFragment();

        $actual = $this->self->getFragment();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_host_is_retrieved()
    {
        $expect = $this->psr->getHost();

        $actual = $this->self->getHost();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_path_is_retrieved()
    {
        $expect = $this->psr->getPath();

        $actual = $this->self->getPath();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_port_is_retrieved()
    {
        $expect = $this->psr->getPort();

        $actual = $this->self->getPort();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_query_string_is_retrieved()
    {
        $expect = $this->psr->getQuery();

        $actual = $this->self->getQuery();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_scheme_is_retrieved()
    {
        $expect = $this->psr->getScheme();

        $actual = $this->self->getScheme();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_user_info_is_retrieved()
    {
        $expect = $this->psr->getUserInfo();

        $actual = $this->self->getUserInfo();

        $this->assertEquals($expect, $actual);
    }
}
