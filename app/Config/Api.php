<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Api extends BaseConfig
{
    public string $baseURL = 'https://jsonplaceholder.typicode.com'; // sample or your API

    public int $timeout = 10;

    public array $headers = [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json'
    ];
}