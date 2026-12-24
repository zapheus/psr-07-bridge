<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr as Psr;
use Zapheus\Http\Message as Zapheus;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UploadedFileTest extends Psr\Testcase
{
    /**
     * @var string
     */
    protected $file;

    /**
     * @var \Psr\Http\Message\UploadedFileInterface
     */
    protected $self;

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $file = $this->file = __DIR__ . '/../Fixture/Views/PopPop.php';

        $this->self = $this->instance($file);
    }

    /**
     * @return void
     */
    public function test_passed_if_client_filename_is_retrieved()
    {
        $expect = basename($this->file);

        $actual = $this->self->getClientFilename();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_client_media_type_is_retrieved()
    {
        $expect = mime_content_type($this->file);

        $actual = $this->self->getClientMediaType();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_upload_error_is_retrieved()
    {
        $expect = UPLOAD_ERR_OK;

        $actual = $this->self->getError();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_size_is_retrieved()
    {
        $expect = filesize($this->file);

        $actual = $this->self->getSize();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_stream_is_retrieved()
    {
        $expect = 'Psr\Http\Message\StreamInterface';

        $actual = $this->self->getStream();

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_file_is_moved()
    {
        $target = str_replace('PopPop', 'NewFile', $this->file);

        $this->self->moveTo($target);

        $this->assertFileExists($target);

        $uploaded = $this->instance($target);

        $uploaded->moveTo($this->file);
    }

    /**
     * @param string $file
     *
     * @return \Psr\Http\Message\UploadedFileInterface
     */
    protected function instance($file)
    {
        file_put_contents($file, 'Hello world');

        $size = filesize($file);

        $name = basename($file);

        $type = mime_content_type($file);

        $zapheus = new Zapheus\File($file, $name, UPLOAD_ERR_OK);

        return new UploadedFile($zapheus);
    }
}
