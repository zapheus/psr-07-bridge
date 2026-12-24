<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Factory as Factory;
use Zapheus\Http\Message as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ServerRequestTest extends Psr\Testcase
{
    /**
     * @var array<string, string>
     */
    protected $server = array();

    /**
     * @var \Psr\Http\Message\ServerRequestInterface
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

        $factory = new Factory\File;

        $factory->withFile($file);

        $factory->withClientFilename(basename($file));

        $files = array('file' => array($factory->make()));

        $factory = new Factory\Request;

        $factory->withServerParams($server);

        $request = $factory->withUploadedFiles($files)->make();

        $this->server = $request->getServerParams();

        $this->self = new ServerRequest($request);
    }

    /**
     * @return void
     */
    public function test_passed_if_attribute_is_retrieved()
    {
        $expect = 'Rougin Royce';

        $request = $this->self->withAttribute('name', $expect);

        $actual = $request->getAttribute('name');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_attributes_are_retrieved()
    {
        $expect = array('name' => 'Rougin Royce');

        $request = $this->self->withAttribute('name', 'Rougin Royce');

        $actual = $request->getAttributes();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_cookie_params_are_retrieved()
    {
        $expect = array('name' => 'Rougin', 'address' => 'Tomorrowland');

        $request = $this->self->withCookieParams($expect);

        $actual = $request->getCookieParams();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_parsed_body_is_retrieved()
    {
        $expect = array('name' => 'Rougin Royce', 'age' => 20);

        $request = $this->self->withParsedBody($expect);

        $actual = $request->getParsedBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_query_params_are_retrieved()
    {
        $expect = array('name' => 'Rougin Royce', 'age' => 20);

        $request = $this->self->withQueryParams($expect);

        $actual = $request->getQueryParams();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_server_params_are_retrieved()
    {
        $expect = $this->server;

        $actual = $this->self->getServerParams();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_uploaded_files_are_retrieved()
    {
        $file = new Psr\UploadedFile('/test.txt', 0, 0, 'test.txt', 'text/plain');

        $expect = array($file);

        $request = $this->self->withUploadedFiles(array($file));

        $actual = $request->getUploadedFiles();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_attribute_is_removed()
    {
        $request = $this->self->withoutAttribute('REQUEST_METHOD');

        $this->assertNull($request->getAttribute('REQUEST_METHOD'));
    }

    /**
     * @return void
     */
    public function test_passed_if_request_target_is_retrieved()
    {
        $expect = 'origin-form';

        $request = $this->self->withRequestTarget($expect);

        $actual = $request->getRequestTarget();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_http_method_is_retrieved()
    {
        $expect = 'POST';

        $request = $this->self->withMethod($expect);

        $actual = $request->getMethod();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_uri_instance_is_retrieved()
    {
        $expect = new Psr\Uri('https://roug.in');

        $request = $this->self->withUri($expect);

        $actual = $request->getUri();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_body_is_set()
    {
        $zapheus = new Zapheus\Stream($this->stream('php://temp', 'r+'));

        $stream = new Stream($zapheus);

        $stream->write('Hello, world');

        $message = $this->self->withBody($stream);

        $expect = $stream->__toString();

        $actual = $message->getBody()->__toString();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_header_is_retrieved()
    {
        $request = $this->self->withHeader('name', 'Rougin');

        $expect = array('Rougin');

        $actual = $request->getHeader('name');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_header_line_is_retrieved()
    {
        $names = array('Rougin', 'Royce');

        $request = $this->self->withHeader('names', $names);

        $expect = 'Rougin,Royce';

        $actual = $request->getHeaderLine('names');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_headers_are_retrieved()
    {
        $names = array('Rougin', 'Royce');

        $request = $this->self->withHeader('names', $names);

        $expect = array('names' => $names);

        $actual = $request->getHeaders();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_header_is_added()
    {
        $request = $this->self->withHeader('name', 'Rougin');

        $request = $request->withAddedHeader('name', 'Royce');

        $expect = array('Rougin', 'Royce');

        $actual = $request->getHeader('name');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_protocol_version_is_retrieved()
    {
        $expect = '2.0';

        $request = $this->self->withProtocolVersion($expect);

        $actual = $request->getProtocolVersion();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_header_is_removed()
    {
        $request = $this->self->withHeader('name', 'Rougin');

        $request = $request->withAddedHeader('framework', 'Zapheus');

        $request = $request->withoutHeader('name');

        $this->assertFalse($request->hasHeader('name'));
    }
}
