<?php

/**
 * This file is only to be used for "PHPstan".
 * For its autoloading, kindly see "Version".
 */

// @codeCoverageIgnoreStart
use Zapheus\Bridge\Psr\Version;

$number = Version::isVersion2() ? '\V2' : '\V1';

// Aliases for the PSR-07 implementation -----
$ns = 'Zapheus\Bridge\Psr';

$orig = $ns . $number . '\Message';
class_alias($orig, $ns . '\PsrMessage');

$orig = $ns . $number . '\Request';
class_alias($orig, $ns . '\PsrRequest');

$orig = $ns . $number . '\Response';
class_alias($orig, $ns . '\PsrResponse');

$orig = $ns . $number . '\ServerRequest';
class_alias($orig, $ns . '\PsrServerRequest');

$orig = $ns . $number . '\Stream';
class_alias($orig, $ns . '\PsrStream');

$orig = $ns . $number . '\UploadedFile';
class_alias($orig, $ns . '\PsrUploadedFile');

$orig = $ns . $number . '\Uri';
class_alias($orig, $ns . '\PsrUri');
// -------------------------------------------

// Aliases for the Interop implementation ---
$in = 'Zapheus\Bridge\Psr\Interop';

$orig = $in . $number . '\Stream';
class_alias($orig, $in . '\PsrStream');

$orig = $in . $number . '\UploadedFile';
class_alias($orig, $in . '\PsrUploadedFile');
// ------------------------------------------
// @codeCoverageIgnoreEnd
