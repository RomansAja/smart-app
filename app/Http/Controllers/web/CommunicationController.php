<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\CommunicationController as ApiController;

class CommunicationController extends Controller
{
    //
    public function getAll(ApiController $api)
    {
        $response = $api->getAllCommunication(request());

        $raw = $response->getData(true);

        $data = $raw['data']['data'] ?? $raw['data'] ?? [];

        return view('pages.dashboard.komunikasi', [
            'data' => $data
        ]);
    }    
}
