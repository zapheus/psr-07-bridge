<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr as Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class FileTest extends Psr\Testcase
{
    /**
     * @var string
     */
    protected $file;

    /**
     * @var \Zapheus\Contract\Http\Message\File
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
    public function test_passed_if_file_name_is_retrieved()
    {
        $expect = basename($this->file);

        $actual = $this->self->getClientFilename();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_file_type_is_retrieved()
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
    public function test_passed_if_file_size_is_retrieved()
    {
        $expect = filesize($this->file);

        $actual = $this->self->getSize();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_file_stream_is_retrieved()
    {
        $expect = 'Zapheus\Contract\Http\Message\Stream';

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
     * @return \Zapheus\Contract\Http\Message\File
     */
    protected function instance($file)
    {
        file_put_contents($file, 'Hello world');

        $size = filesize($file);

        $size = $size === false ? null : $size;

        $name = basename($file);

        $type = mime_content_type($file);

        $type = $type === false ? null : $type;

        $psr = new Psr\UploadedFile($file, $size, UPLOAD_ERR_OK, $name, $type);

        return new File($psr);
    }
}
