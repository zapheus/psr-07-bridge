<?php

namespace Zapheus\Bridge\Psr;

use LegacyPHPUnit\TestCase as Legacy;

/**
 * @codeCoverageIgnore
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Testcase extends Legacy
{
    /**
     * @var string|null
     */
    protected $error = null;

    /**
     * Catches the message of a triggered error.
     *
     * @param integer $severity
     * @param string  $message
     *
     * @return boolean
     */
    public function catchError($severity, $message)
    {
        $this->error = $message;

        return true;
    }

    /**
     * @param string $needle
     * @param string $haystack
     * @param string $message
     *
     * @return void
     */
    public function doAssertStringContainsString($needle, $haystack, $message = '')
    {
        /** @phpstan-ignore-next-line */
        if (method_exists($this, 'assertStringContainsString'))
        {
            /** @phpstan-ignore-next-line */
            $this->assertStringContainsString($needle, $haystack, $message);

            return;
        }

        /** @phpstan-ignore-next-line */
        $this->assertContains($needle, $haystack, $message);
    }

    /**
     * @param string $exception
     *
     * @return void
     */
    public function doExpectException($exception)
    {
        /** @phpstan-ignore-next-line */
        if (method_exists($this, 'expectException'))
        {
            /** @phpstan-ignore-next-line */
            $this->expectException($exception);

            return;
        }

        /** @phpstan-ignore-next-line */
        $this->setExpectedException($exception);
    }

    /**
     * @param string $message
     *
     * @return void
     */
    public function doExpectExceptionMessage($message)
    {
        /** @phpstan-ignore-next-line */
        if (method_exists($this, 'expectExceptionMessage'))
        {
            $this->expectExceptionMessage($message);

            return;
        }

        /** @phpstan-ignore-next-line */
        $this->setExpectedException('Exception', $message);
    }

    /**
     * Opens a stream resource for the given file and mode.
     *
     * @param string $file
     * @param string $mode
     *
     * @return resource
     * @throws \RuntimeException
     */
    protected function stream($file, $mode)
    {
        $stream = fopen($file, $mode);

        if ($stream === false)
        {
            throw new \RuntimeException('Could not open the stream');
        }

        return $stream;
    }
}
