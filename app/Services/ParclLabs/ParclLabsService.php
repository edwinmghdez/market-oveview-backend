<?php

namespace App\Services\ParclLabs;

use App\Services\ParclLabs\ParclLabsServiceInterface;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ParclLabsService implements ParclLabsServiceInterface
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    private function options()
    {
        return [
            'Authorization' => env('PARCL_LABS_API_KEY'),
        ];
    }

    private function buildUrl(string $endpoint, array $filter = []): string
    {
        $baseUrl = env('PARCL_LABS_BASE_URL') . $endpoint;
        $query = http_build_query($filter);

        return $query ? $baseUrl . '?' . $query: $baseUrl;
    }

    public function buildResponse(string $url)
    {
        $response = $this->client->get($url, [
            'headers' => $this->options(),
            'verify' => false,
            'http_errors' => false
        ]);

        $statusCode = $response->getStatusCode();
        $message = $statusCode == 500 ? 'Server Error' : 'Bad Request';

        $data = $response->getBody();
        $data =json_decode($data, true);

        if ($statusCode == 400 || $statusCode == 500) {
            throw new CustomException($message, $statusCode);
        }

        return $data;
    }

    public function search(array $filter = [])
    {
        $url = $this->buildUrl('search/markets', $filter);
        return $this->buildResponse($url);
    }

    public function housingEventPrices($parcl_id, array $filter = [])
    {
        $url = $this->buildUrl('market_metrics/'.$parcl_id.'/housing_event_prices', $filter);
        return $this->buildResponse($url);
    }

    public function housingEventCounts($parcl_id, array $filter = [])
    {
        $url = $this->buildUrl('market_metrics/'.$parcl_id.'/housing_event_counts', $filter);
        return $this->buildResponse($url);
    }
}