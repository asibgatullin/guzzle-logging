<?php

namespace GuzzleLogging\Services;

use Carbon\Carbon;
use Exception;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\BadResponseException;
use Psr\Http\Message\ResponseInterface;

class CustomGuzzleClient extends GuzzleClient
{
    protected $id;
    protected $feedId;
    protected $isFinalize;
    protected $provider;
    protected $type;

    public function setId($id): void
    {
        $this->id = $id;
    }

    public function setFeedId($feedId): void
    {
        $this->feedId = $feedId;
    }

    public function setIsFinalize($isFinalize): void
    {
        $this->isFinalize = $isFinalize;
    }

    public function setProvider($provider): void
    {
        $this->provider = $provider;
    }

    public function setType($type): void
    {
        $this->type = $type;
    }

    public function get($uri, array $options = []): ResponseInterface
    {
        $method = 'GET';
        $headers = $options['headers'] ?? [];
        $params = $options['query'] ?? [];
        $occurredAt = Carbon::now();
        $start = time();

        try {
            $response = parent::get($uri, $options);
            $time = time() - $start;
            $responseAt = Carbon::now();

            $this->setLog(
                $this->type,
                $this->id,
                $this->feedId,
                $this->isFinalize,
                $this->provider,
                $uri,
                $method,
                json_encode($headers),
                json_encode($params),
                $occurredAt->toDateTimeString(),
                $responseAt->toDateTimeString(),
                $time,
                $response,
            );
        } catch (BadResponseException $exception) {
            $response = $exception->getResponse();
            $time = time() - $start;
            $responseAt = Carbon::now();

            $this->setLog(
                $this->type,
                $this->id,
                $this->feedId,
                $this->isFinalize,
                $this->provider,
                $uri,
                $method,
                json_encode($headers),
                json_encode($params),
                $occurredAt->toDateTimeString(),
                $responseAt->toDateTimeString(),
                $time,
                $response,
            );
            throw $exception;
        }

        return $response;
    }

    public function post($uri, array $options = []): ResponseInterface
    {
        $method = 'POST';
        $headers = $options['headers'] ?? [];
        $params = array_diff_key($options, ['headers']);
        $occurredAt = Carbon::now();
        $start = time();

        try {
            $response = parent::post($uri, $options);
            $time = time() - $start;
            $responseAt = Carbon::now();

            $this->setLog(
                $this->type,
                $this->id,
                $this->feedId,
                $this->isFinalize,
                $this->provider,
                $uri,
                $method,
                json_encode($headers),
                json_encode($params),
                $occurredAt->toDateTimeString(),
                $responseAt->toDateTimeString(),
                $time,
                $response,
            );
        } catch (BadResponseException $exception) {
            $response = $exception->getResponse();
            $time = time() - $start;
            $responseAt = Carbon::now();

            $this->setLog(
                $this->type,
                $this->id,
                $this->feedId,
                $this->isFinalize,
                $this->provider,
                $uri,
                $method,
                json_encode($headers),
                json_encode($params),
                $occurredAt->toDateTimeString(),
                $responseAt->toDateTimeString(),
                $time,
                $response,
            );
            throw $exception;
        }

        return $response;
    }

    protected function setLog(
        string $type,
        int $id,
        int $feedId,
        bool $isFinalize,
        string $provider,
        string $url,
        string $method,
        string $headers,
        string $params,
        string $occurredAt,
        string $responseAt,
        int $time,
        ResponseInterface $response
    ) {
        $code = $response->getStatusCode();
        $level = $code == 200 ? 'info' : 'error';
        $responseHeaders = $response->getHeaders();
        $responseParams = $response->getBody()->getContents();
        $response->getBody()->rewind();

        try {
            $this->client = (new DbConnectClient(env('LOGS_CLICKHOUSE_DATABASE')))
                ->getClient();

            $this->client->insert(
                'external_stat_logs',
                [
                    [
                        $id,
                        $feedId,
                        $isFinalize ? 1 : 0,
                        $provider,
                        $url,
                        $method,
                        $headers,
                        $params,
                        $occurredAt,
                        $responseAt,
                        $code,
                        $level,
                        $type,
                        $responseHeaders,
                        $responseParams,
                        $time,
                    ],
                ],
                [
                    'ProviderId',
                    'FeedId',
                    'IsFinalize',
                    'Provider',
                    'URL',
                    'Method',
                    'Headers',
                    'Params',
                    'OccurredAt',
                    'ResponseAt',
                    'Code',
                    'Level',
                    'Type',
                    'ResponseHeaders',
                    'Response',
                    'Time',
                ],
            );
        } catch (Exception $e) {
        }
    }
}
