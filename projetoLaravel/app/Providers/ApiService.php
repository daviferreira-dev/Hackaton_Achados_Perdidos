<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiService
{
    protected $baseUrl;

    public function __construct()
    {
        // ALTERE AQUI: URL da API do professor
        $this->baseUrl = env('http://hackathon.tecnologia.ws/api');
    }

    public function getCompetitionInfo()
    {
        return $this->makeRequest('/competition');
    }

    public function getParticipants()
    {
        return $this->makeRequest('/participants');
    }

    public function getRanking()
    {
        return $this->makeRequest('/ranking');
    }

    public function getProjects()
    {
        return $this->makeRequest('/projects');
    }

    public function getProject($id)
    {
        return $this->makeRequest("/projects/{$id}");
    }

    protected function makeRequest($endpoint, $method = 'GET', $data = [])
    {
        try {
            $url = $this->baseUrl . $endpoint;
            
            $response = Http::timeout(30)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->$method($url, $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('API Request Failed', [
                'url' => $url,
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception("Erro na API: " . $response->status());

        } catch (\Exception $e) {
            Log::error('API Service Error', [
                'message' => $e->getMessage(),
                'endpoint' => $endpoint
            ]);
            
            throw $e;
        }
    }
}