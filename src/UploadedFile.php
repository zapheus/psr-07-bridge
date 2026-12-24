<?php

namespace Zapheus\Bridge\Psr;

use Psr\Http\Message\UploadedFileInterface;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class UploadedFile implements UploadedFileInterface
{
    /**
     * @var string
     */
    protected $file;

    /**
     * @var integer|null
     */
    protected $size;

    /**
     * @var integer
     */
    protected $error;

    /**
     * @var string|null
     */
    protected $name;

    /**
     * @var string|null
     */
    protected $media;

    /**
     * Initializes the uploaded file instance.
     *
     * @param string       $file
     * @param integer|null $size
     * @param integer      $error
     * @param string|null  $name
     * @param string|null  $media
     */
    public function __construct($file, $size = null, $error = UPLOAD_ERR_OK, $name = null, $media = null)
    {
        $this->error = $error;

        $this->file = $file;

        $this->media = $media;

        $this->name = $name;

        $this->size = $size;
    }

    /**
     * Retrieves the filename sent by the client.
     *
     * @return string|null
     */
    public function getClientFilename()
    {
        return $this->name;
    }

    /**
     * Retrieves the media type sent by the client.
     *
     * @return string|null
     */
    public function getClientMediaType()
    {
        return $this->media;
    }

    /**
     * Retrieves the error associated with the uploaded file.
     *
     * @return integer
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Retrieves the file size.
     *
     * @return integer|null
     */
    public function getSize()
    {
        return $this->size;
    }

    /**
     * Retrieves a stream representing the uploaded file.
     *
     * @return \Psr\Http\Message\StreamInterface
     * @throws \RuntimeException
     */
    public function getStream()
    {
        // TODO: Add \RuntimeException

        $stream = fopen($this->file, 'r+');

        $stream = $stream === false ? null : $stream;

        return new Stream($stream);
    }

    /**
     * Move the uploaded file to a new location.
     *
     * @param string $target
     *
     * @return void
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     */
    public function moveTo($target)
    {
        // TODO: Add \InvalidArgumentException
        // TODO: Add \RuntimeException

        rename($this->file, $target);
    }

    /**
     * Parses the $_FILES into multiple \File instances.
     *
     * @param array<string, array{tmp_name: array<int|string, string>|string, size: array<int|string, int>|int, error: array<int|string, int>|int, name: array<int|string, string>|string, type: array<int|string, string>|string}> $uploaded
     * @param array<string, \Psr\Http\Message\UploadedFileInterface[]>                                                                                                                                                              $files
     *
     * @return array<string, \Psr\Http\Message\UploadedFileInterface[]>
     */
    public static function normalize(array $uploaded, $files = array())
    {
        foreach (self::diverse($uploaded) as $name => $file)
        {
            $items = array();

            foreach ($file['name'] as $key => $value)
            {
                array_push($items, self::create($file, $key));
            }

            $files[$name] = $items;
        }

        return $files;
    }

    /**
     * Creates a new UploadedFile instance.
     *
     * @param array{tmp_name: array<int|string, string>, size: array<int|string, int>, error: array<int|string, int>, name: array<int|string, string>, type: array<int|string, string>} $file
     * @param integer|string                                                                                                                                                            $key
     *
     * @return \Psr\Http\Message\UploadedFileInterface
     */
    protected static function create(array $file, $key)
    {
        $tmp = $file['tmp_name'][$key];

        $size = $file['size'][$key];

        $error = $file['error'][$key];

        $original = $file['name'][$key];

        $type = $file['type'][$key];

        return new UploadedFile($tmp, $size, $error, $original, $type);
    }

    /**
     * Diverse the $_FILES into a consistent result.
     *
     * @param array<string, array{tmp_name: array<int|string, string>|string, size: array<int|string, int>|int, error: array<int|string, int>|int, name: array<int|string, string>|string, type: array<int|string, string>|string}> $uploaded
     *
     * @return array<string, array{tmp_name: array<int|string, string>, size: array<int|string, int>, error: array<int|string, int>, name: array<int|string, string>, type: array<int|string, string>}>
     */
    protected static function diverse(array $uploaded)
    {
        $result = array();

        foreach ($uploaded as $file => $item)
        {
            $result[$file] = array(
                'tmp_name' => is_array($item['tmp_name']) ? $item['tmp_name'] : array($item['tmp_name']),
                'size' => is_array($item['size']) ? $item['size'] : array($item['size']),
                'error' => is_array($item['error']) ? $item['error'] : array($item['error']),
                'name' => is_array($item['name']) ? $item['name'] : array($item['name']),
                'type' => is_array($item['type']) ? $item['type'] : array($item['type']),
            );
        }

        return $result;
    }
}
