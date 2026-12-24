<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr as Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class StreamTest extends Psr\Testcase
{
    /**
     * @var \Zapheus\Contract\Http\Message\Stream
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $file = __DIR__ . '/../Fixture/Views/LoremIpsum.php';

        $resource = $this->stream($file, 'r');

        $psr = new Psr\Stream($resource);

        $this->self = new Stream($psr);
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_to_string_works()
    {
        $expect = 'Lorem ipsum dolor sit amet';

        $actual = $this->self->__toString();

        $this->self->close();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_contents_are_read_with_writable_stream()
    {
        $this->doExpectException('RuntimeException');

        $file = __DIR__ . '/../Fixture/Views/HelloWorld.php';

        $resource = $this->stream($file, 'w');

        $stream = new Stream(new Psr\Stream($resource));

        $stream->getContents();
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_read()
    {
        $expect = 'Lorem ipsum dolor sit amet';

        $actual = $this->self->read(26);

        $this->self->close();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_is_read_with_writable_stream()
    {
        $this->doExpectException('RuntimeException');

        $file = __DIR__ . '/../Fixture/Views/HelloWorld.php';

        $resource = $this->stream($file, 'w');

        $stream = new Stream(new Psr\Stream($resource));

        $stream->read(4);
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_rewound()
    {
        // TODO: Must be connected to Psr\Stream::rewind
        $expect = 'Lorem ipsum dolor sit amet';

        $this->self->rewind();

        $actual = $this->self->getContents();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_written()
    {
        $file = __DIR__ . '/../Fixture/Views/PopPop.php';

        $resource = $this->stream($file, 'r+');

        $stream = new Stream(new Psr\Stream($resource));

        $expect = 'Hello world dolor sit amet';

        $stream->write($expect);

        $actual = $stream->__toString();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_is_written_with_readable_stream()
    {
        $this->doExpectException('RuntimeException');

        $file = __DIR__ . '/../Fixture/Views/LoremIpsum.php';

        $resource = $this->stream($file, 'r');

        $stream = new Stream(new Psr\Stream($resource));

        $stream->write('Hello world');
    }
}
