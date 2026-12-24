<?php

namespace Zapheus\Bridge\Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class StreamTest extends Testcase
{
    /**
     * @var resource
     */
    protected $file;

    /**
     * @var string
     */
    protected $filepath;

    /**
     * @var \Psr\Http\Message\StreamInterface
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $root = __DIR__ . DIRECTORY_SEPARATOR . 'Fixture';

        $this->filepath = $root . '/Views/NewFile.php';

        $this->file = $this->stream($root . '/Views/LoremIpsum.php', 'r');

        $this->self = new Stream($this->file);
    }

    /**
     * @return void
     */
    public function test_failed_if_contents_are_read_after_close()
    {
        $this->doExpectException('RuntimeException');

        $this->self->close();

        $this->self->getContents();
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_detached()
    {
        $expect = 'stream';

        $resource = $this->self->detach();

        $actual = $resource === null ? '' : get_resource_type($resource);

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_not_at_eof()
    {
        $stream = new Stream($this->stream($this->filepath, 'w'));

        $this->assertFalse($stream->eof());
    }

    /**
     * @return void
     */
    public function test_passed_if_contents_are_retrieved()
    {
        $expect = 'Lorem ipsum dolor sit amet';

        $actual = $this->self->__toString();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_contents_are_read_with_writable_stream()
    {
        $this->doExpectException('RuntimeException');

        $stream = new Stream($this->stream($this->filepath, 'w'));

        $stream->getContents();
    }

    /**
     * @return void
     */
    public function test_passed_if_metadata_is_retrieved()
    {
        $file = $this->stream($this->filepath, 'r');

        $expect = stream_get_meta_data($file);

        $stream = new Stream($file);

        $actual = $stream->getMetadata();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_size_is_retrieved()
    {
        $expect = 26;

        $actual = $this->self->getSize();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_size_is_null_after_detach()
    {
        // Detach the underlying resource first ---
        $this->self->detach();
        // ----------------------------------------

        // Verify the size is null without a stream ---
        $this->assertNull($this->self->getSize());
        // -------------------------------------------
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_read()
    {
        $expect = 'Lore';

        $actual = $this->self->read(4);

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_is_read_with_writable_stream()
    {
        $this->doExpectException('RuntimeException');

        $stream = new Stream($this->stream($this->filepath, 'w'));

        $stream->read(55);
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_seeked()
    {
        $expect = 2;

        $stream = new Stream($this->stream($this->filepath, 'w'));

        $stream->seek($expect);

        $actual = $stream->tell();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_is_seeked_after_detach()
    {
        $this->doExpectException('RuntimeException');

        $stream = new Stream($this->stream($this->filepath, 'w'));

        $stream->detach() && $stream->seek(2);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_position_is_read_after_detach()
    {
        $this->doExpectException('RuntimeException');

        $stream = new Stream($this->stream($this->filepath, 'w'));

        $stream->detach() && $stream->tell();
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_written()
    {
        $expect = 'Lorem ipsum dolor sit amet elit.';

        $stream = new Stream($this->stream($this->filepath, 'w+'));

        $stream->write($expect);

        $stream = new Stream($this->stream($this->filepath, 'r'));

        $actual = $stream->getContents();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_failed_if_stream_is_written_with_readable_stream()
    {
        $this->doExpectException('RuntimeException');

        $stream = new Stream($this->stream($this->filepath, 'r'));

        $stream->write('Hello') && $stream->getContents();
    }
}
