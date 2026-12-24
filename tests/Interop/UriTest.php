<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Message as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UriTest extends Psr\Testcase
{
    /**
     * @var \Zapheus\Contract\Http\Message\Uri
     */
    protected $zapheus;

    /**
     * @var \Psr\Http\Message\UriInterface
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $url = 'https://me@roug.in:400/about#test';

        $zapheus = new Zapheus\Uri($url);

        $this->self = new Uri($this->zapheus = $zapheus);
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
        $expect = $this->zapheus->getFragment();

        $actual = $this->self->getFragment();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_fragment_is_set()
    {
        $expect = 'test';

        $uri = $this->self->withFragment($expect);

        $actual = $uri->getFragment();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_host_is_retrieved()
    {
        $expect = $this->zapheus->getHost();

        $actual = $this->self->getHost();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_host_is_set()
    {
        $expect = 'roug.in';

        $uri = $this->self->withHost($expect);

        $actual = $uri->getHost();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_path_is_retrieved()
    {
        $expect = $this->zapheus->getPath();

        $actual = $this->self->getPath();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_path_is_set()
    {
        $expect = '/test';

        $uri = $this->self->withPath($expect);

        $actual = $uri->getPath();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_port_is_retrieved()
    {
        $expect = $this->zapheus->getPort();

        $actual = $this->self->getPort();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_port_is_set()
    {
        $expect = 500;

        $uri = $this->self->withPort($expect);

        $actual = $uri->getPort();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_query_string_is_retrieved()
    {
        $expect = $this->zapheus->getQuery();

        $actual = $this->self->getQuery();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_query_string_is_set()
    {
        $expect = 'type=user';

        $uri = $this->self->withQuery($expect);

        $actual = $uri->getQuery();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_scheme_is_retrieved()
    {
        $expect = $this->zapheus->getScheme();

        $actual = $this->self->getScheme();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_scheme_is_set()
    {
        $expect = 'http';

        $uri = $this->self->withScheme($expect);

        $actual = $uri->getScheme();

        $this->assertEquals('http', $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_user_info_is_retrieved()
    {
        $expect = $this->zapheus->getUserInfo();

        $actual = $this->self->getUserInfo();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_user_info_with_password_is_set()
    {
        $expect = 'username:password';

        $uri = $this->self->withUserInfo('username', 'password');

        $actual = $uri->getUserInfo();

        $this->assertEquals($expect, $actual);
    }
}
