<?php

namespace App\Http\Controllers\Resources;

use App\Http\Controllers\Controller;
use App\Services\ParclLabs\ParclLabsService;
use Illuminate\Http\Request;

class MarketController extends Controller
{
    protected ParclLabsService $service;

    public function __construct(ParclLabsService $service)
    {
        $this->service = $service;
    }

    private function buildFilters(Request $request): array
    {
        return [
            'offset' => $request->input('offset'),
            'query' => $request->input('query')
        ];
    }

    public function search(Request $request)
    {
        return response()->json($this->service->search($this->buildFilters($request)));
    }

    public function housingEventPrices($parcl_id, Request $request)
    {
        return response()->json($this->service->housingEventPrices($parcl_id, $this->buildFilters($request)));
    }

    public function housingEventCounts($parcl_id, Request $request)
    {
        return response()->json($this->service->housingEventCounts($parcl_id, $this->buildFilters($request)));
    }
}