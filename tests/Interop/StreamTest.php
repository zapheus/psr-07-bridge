<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Message as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class StreamTest extends Psr\Testcase
{
    /**
     * @var \Psr\Http\Message\StreamInterface
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $file = __DIR__ . '/../Fixture/Views/LoremIpsum.php';

        $resource = $this->stream($file, 'r');

        $zapheus = new Zapheus\Stream($resource);

        $this->self = new Stream($zapheus);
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
    public function test_passed_if_stream_is_rewound()
    {
        // TODO: Must be connected to Zapheus\Stream::rewind
        $expect = 'Lorem ipsum dolor sit amet';

        $this->self->rewind();

        $actual = $this->self->getContents();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_is_seeked_after_detach()
    {
        $this->doExpectException('RuntimeException');

        $file = __DIR__ . '/../Fixture/Views/HelloWorld.php';

        $resource = $this->stream($file, 'w');

        $stream = new Stream(new Zapheus\Stream($resource));

        $stream->detach();

        $stream->seek(2);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_position_is_read_after_detach()
    {
        $this->doExpectException('RuntimeException');

        $file = __DIR__ . '/../Fixture/Views/HelloWorld.php';

        $resource = $this->stream($file, 'w');

        $stream = new Stream(new Zapheus\Stream($resource));

        $stream->detach();

        $stream->tell();
    }
}
