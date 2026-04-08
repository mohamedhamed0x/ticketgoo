<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class ApiSportsFootballService
{
    protected string $baseUrl;
    protected string $host;
    protected ?string $token;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.api_sports_football.base_url'), '/');
        $this->host = config('services.api_sports_football.host');
        $this->token = config('services.api_sports_football.token');
    }

    /**
     * Retrieve league standings for a given season.
     *
     * @param  int  $leagueId
     * @param  int  $season
     * @return array
     *
     * @throws \RuntimeException
     */
    public function standings(int $leagueId, int $season): array
    {
        $response = $this->request('standings', [
            'league' => $leagueId,
            'season' => $season,
        ]);

        return Arr::get($response, 'response', []);
    }

    /**
     * Retrieve upcoming fixtures for a league and season.
     *
     * @param  array  $filters
     * @return array
     *
     * @throws \RuntimeException
     */
    public function fixtures(array $filters = []): array
    {
        $response = $this->request('fixtures', $filters);

        return Arr::get($response, 'response', []);
    }

    /**
     * Perform a request against the API-Sports football endpoint.
     *
     * @param  string  $path
     * @param  array  $query
     * @return array
     *
     * @throws \RuntimeException
     */
    protected function request(string $path, array $query = []): array
    {
        if (empty($this->token)) {
            throw new \RuntimeException('API-Sports token is not configured.');
        }

        try {
            $response = Http::withHeaders([
                'x-rapidapi-key' => $this->token,
                'x-rapidapi-host' => $this->host,
            ])->timeout(10)
                ->baseUrl($this->baseUrl)
                ->get($path, $query)
                ->throw();
        } catch (RequestException|ConnectionException $exception) {
            throw new \RuntimeException('Unable to reach the API-Sports service.', 0, $exception);
        }

        return $response->json();
    }
}
