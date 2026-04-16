<?php

namespace App\Controllers;

use App\Libraries\ApiService;

class ApiTest extends BaseController
{
    public function index()
    {
        $api = new ApiService();

        try {
            $response = $api->get('/users');

            $users = json_decode($response->getBody(), true);

            return view('api_test', [
                'users' => $users
            ]);

        } catch (\Exception $e) {
            return view('api_test', [
                'error' => $e->getMessage()
            ]);
        }
    }
}