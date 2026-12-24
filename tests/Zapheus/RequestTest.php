<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Factory as Factory;
use Zapheus\Http\Message as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RequestTest extends Psr\Testcase
{
    /**
     * @var array<string, string>
     */
    protected $server = array();

    /**
     * @var \Zapheus\Http\Factory\Request
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $server = array(
            'REQUEST_METHOD' => 'GET',
            'REQUEST_URI' => '/',
            'SERVER_NAME' => 'roug.in',
            'SERVER_PORT' => '8000',
        );

        $file = __DIR__ . '/../Fixture/Views/HelloWorld.php';

        $size = filesize($file);

        $size = $size === false ? 0 : $size;

        $type = mime_content_type($file);

        $type = $type === false ? '' : $type;

        $files = array(
            'file' => array(
                'error' => array(0),
                'name' => array(basename($file)),
                'size' => array($size),
                'tmp_name' => array($file),
                'type' => array($type),
            ),
        );

        $request = new Psr\ServerRequest($server, array(), array(), $files);

        $this->server = $request->getServerParams();

        $request = new Request($request);

        $this->self = new Factory\Request;

        $this->self->setRequest($request);
    }

    /**
     * @return void
     */
    public function test_passed_if_attributes_are_retrieved()
    {
        $expect = array('name' => 'Rougin Royce');

        $factory = $this->self->withAttributes($expect);

        $actual = $factory->make()->getAttributes();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_cookies_are_retrieved()
    {
        $expect = array('name' => 'Rougin', 'address' => 'Tomorrowland');

        $factory = $this->self->withCookieParams($expect);

        $actual = $factory->make()->getCookieParams();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_data_is_retrieved()
    {
        $expect = array('name' => 'Rougin Royce', 'age' => 20);

        $factory = $this->self->withParsedBody($expect);

        $actual = $factory->make()->getParsedBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_files_are_retrieved()
    {
        $file = __DIR__ . '/../Fixture/Views/HelloWorld.php';

        $file = new Zapheus\File($file, basename($file));

        $expect = array('file' => array($file));

        $factory = $this->self->withUploadedFiles($expect);

        $actual = $factory->make()->getUploadedFiles();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_http_method_is_retrieved()
    {
        $expect = 'POST';

        $factory = $this->self->withMethod($expect);

        $actual = $factory->make()->getMethod();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_query_params_are_retrieved()
    {
        $expect = array('name' => 'Rougin Royce', 'age' => 20);

        $factory = $this->self->withQueryParams($expect);

        $actual = $factory->make()->getQueryParams();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_server_params_are_retrieved()
    {
        $actual = $this->self->make()->getServerParams();

        $expect = $this->server;

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_request_target_is_retrieved()
    {
        $expect = 'origin-form';

        $factory = $this->self->withRequestTarget($expect);

        $actual = $factory->make()->getRequestTarget();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_uri_instance_is_retrieved()
    {
        $expect = new Zapheus\Uri('https://roug.in');

        $factory = $this->self->withUri($expect);

        $actual = $factory->make()->getUri();

        $this->assertEquals($expect, $actual);
    }
}
