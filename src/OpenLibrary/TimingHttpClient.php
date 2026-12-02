<?php

namespace App\OpenLibrary;

use Monolog\Attribute\WithMonologChannel;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\HttpClient\AsyncDecoratorTrait;
use Symfony\Component\HttpClient\Response\AsyncContext;
use Symfony\Component\HttpClient\Response\AsyncResponse;
use Symfony\Contracts\HttpClient\ChunkInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AsDecorator('open_library.covers')]
#[WithMonologChannel('http_client')]
final class TimingHttpClient implements HttpClientInterface
{
    use AsyncDecoratorTrait; // provides $client, stream() and withOptions()

    public function __construct(
        private HttpClientInterface $client,
        private LoggerInterface $logger
    ) {
    }

    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        return new AsyncResponse($this->client, $method, $url, $options,
            function (ChunkInterface $chunk, AsyncContext $context) use ($method, $url) {
                if ($chunk->isLast()) {
                    $this->logger->info('{method} {url}: {status} in {ms} ms', [
                        'method' => $method,
                        'url' => $url,
                        'status' => $context->getStatusCode(),
                        'ms' => (int) round($context->getInfo('total_time') * 1000),
                    ]);
                }

                yield $chunk;
            });
    }
}
