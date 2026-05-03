<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ConsultationController as ApiController;

class ConsultationController extends Controller
{
    //
    public function getAll(ApiController $api)
    {
        $response = $api->getAllConsultation(request());

        $raw = $response->getData(true);

        $data = $raw['data']['data'] ?? $raw['data'] ?? [];

        return view('pages.dashboard.konsultasi', [
            'data' => $data
        ]);
    }
}
