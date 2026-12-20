<?php

namespace GuzzleLogging\Services;

use ClickHouseDB\Client;

class DbConnectClient
{
    protected $databaseName;

    public function __construct(string $databaseName)
    {
        $this->databaseName = $databaseName;
    }
    public function getClient(): Client
    {
        $client = new Client([
            'host' => env('LOGS_CLICKHOUSE_HOST', 'localhost'),
            'port' => env('LOGS_CLICKHOUSE_PORT', '8123'),
            'username' => env('LOGS_CLICKHOUSE_USERNAME', 'default'),
            'password' => env('LOGS_CLICKHOUSE_PASSWORD', ''),
        ]);
        $client->setTimeout(0);
        $client->database($this->databaseName);
        return $client;
    }
}
