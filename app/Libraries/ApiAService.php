<?php

namespace App\Libraries;

use Config\Api;

class ApiService
{
    protected $client;
    protected $config;

    public function __construct()
    {
        $this->config = new Api();
        $this->client = \Config\Services::curlrequest();
    }

    public function get(string $endpoint)
    {
        return $this->client->get($this->config->baseURL . $endpoint, [
            'headers' => $this->config->headers,
            'timeout' => $this->config->timeout
        ]);
    }

    public function post(string $endpoint, array $data)
    {
        return $this->client->post($this->config->baseURL . $endpoint, [
            'headers' => $this->config->headers,
            'json' => $data,
            'timeout' => $this->config->timeout
        ]);
    }
}