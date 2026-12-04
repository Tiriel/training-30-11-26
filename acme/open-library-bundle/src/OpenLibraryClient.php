<?php

namespace Acme\OpenLibraryBundle;

use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class OpenLibraryClient
{
    public function __construct(
        private HttpClientInterface $httpClient,
        /**
         * @param iterable<SummaryProcessorInterface> $processors
         */
        private iterable $processors,
    ) {
    }

    /** @param list<string> $isbns @return \Generator<string, string|null> */
    public function summariesFor(array $isbns): \Generator
    {
        $responses = [];
        foreach ($this->workKeysFor($isbns) as $isbn => $workKey) {
            $responses[] = $this->httpClient->request('GET', "{$workKey}.json", ['user_data' => $isbn]);
        }

        foreach ($this->httpClient->stream($responses) as $response => $chunk) {
            try {
                if ($chunk->isTimeout()) {
                    $response->cancel();
                } elseif (200 === $response->getStatusCode() && $chunk->isLast()) {
                    $description = $response->toArray()['description'] ?? null;
                    $summary = is_array($description) ? ($description['value'] ?? null) : $description;

                    yield $response->getInfo('user_data') => null === $summary
                        ? null
                        : $this->process($summary);
                }
            } catch (TransportExceptionInterface) {
                $response->cancel();
            }
        }
    }

    /** @param list<string> $isbns @return array<string, string> ISBN => work key */
    private function workKeysFor(array $isbns): array
    {
        $responses = [];
        foreach ($isbns as $isbn) {
            $responses[] = $this->httpClient->request('GET', "isbn/{$isbn}.json", ['user_data' => $isbn]);
        }

        $workKeys = [];
        foreach ($this->httpClient->stream($responses) as $response => $chunk) {
            try {
                if ($chunk->isTimeout()) {
                    $response->cancel(); // idle for 5 s: skip this ISBN
                } elseif (200 === $response->getStatusCode() && $chunk->isLast()) {
                    $workKeys[$response->getInfo('user_data')] = $response->toArray()['works'][0]['key'] ?? null;
                }
            } catch (TransportExceptionInterface) {
                $response->cancel(); // DNS failure, connection refused
            }
        }

        return array_filter($workKeys);
    }

    private function process(string $summary): string
    {
        foreach ($this->processors as $processor) {
            $summary = $processor->process($summary);
        }

        return $summary;
    }
}
