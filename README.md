# PSR-07 (HTTP Message) Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts [PSR-07](http://www.php-fig.org/psr/psr-7) packages to [Zapheus](https://roug.in/zapheus/) HTTP messages and vice versa with its own PSR-07 implementation.

## Installation

Install `PSR-07 Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/psr-07-bridge
```

## Basic usage

The bridge converts messages in both directions, and also ships its own
[PSR-07](http://www.php-fig.org/psr/psr-7) implementation under the
`Zapheus\Bridge\Psr` namespace (`ServerRequest`, `Response`, `Stream`,
`Uri`, and `UploadedFile`).

### PSR to Zapheus

Build a PSR-07 server request from the PHP superglobals, then wrap it in a
Zapheus request:

``` php
use Zapheus\Bridge\Psr\ServerRequest;
use Zapheus\Bridge\Psr\Zapheus\Request;

/** @var \Psr\Http\Message\ServerRequestInterface */
$psr = new ServerRequest($_SERVER, $_COOKIE, $_GET, $_FILES, $_POST);

/** @var \Zapheus\Contract\Http\Message\Request */
$request = new Request($psr);
```

### Zapheus to PSR

Wrap a Zapheus request back into a PSR-7 server request:

``` php
use Zapheus\Bridge\Psr\Interop\ServerRequest;
use Zapheus\Container\Container;
use Zapheus\Contract\Http\Message\Request;
use Zapheus\Http\MessageProvider;
use Zapheus\Provider\Config;

$app = new Container;

// Reads server/query/files from Config ---
$app->set(Config::class, new Config);
// ----------------------------------------

$app = (new MessageProvider)->register($app);

/** @var \Zapheus\Contract\Http\Message\Request */
$zapheus = $app->get(Request::class);

/** @var \Psr\Http\Message\ServerRequestInterface */
$request = new ServerRequest($zapheus);
```

### Standalone PSR implementation

The bridge's own PSR-07 classes can also be used directly:

``` php
use Zapheus\Bridge\Psr\Response;
use Zapheus\Bridge\Psr\Stream;

// Writes to a stream body -------
$file = fopen('php://temp', 'r+');

$body = new Stream($file);

$body->write('Hello world');
// -------------------------------

$response = new Response(200, $body);

// Returns the "Hello world" text ------
echo $response->getBody()->__toString();
// -------------------------------------

// Returns an HTTP 200 status code ---
echo $response->getStatusCode();
// -----------------------------------
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/psr-07-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/psr-07-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/psr-07-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/psr-07-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/psr-07-bridge/actions
[link-changelog]: https://github.com/zapheus/psr-07-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/psr-07-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/psr-07-bridge
[link-downloads]: https://packagist.org/packages/zapheus/psr-07-bridge
[link-license]: https://github.com/zapheus/psr-07-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/psr-07-bridge
