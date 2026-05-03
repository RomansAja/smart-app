<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RiskCategoryController as ApiController;

class RiskCategoryController extends Controller
{
    //
    public function getAll(ApiController $api)
    {
        $response = $api->getAllCategory(request());

        $raw = $response->getData(true);

        $data = $raw['data']['data'] ?? $raw['data'] ?? [];

        return view('pages.dashboard.kategori-risiko', [
            'data' => $data
        ]);
    }
}
