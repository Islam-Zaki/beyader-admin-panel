<?php

namespace App\Services;

use Bunny\Storage\Client;
use Bunny\Storage\Region;
use Illuminate\Support\Facades\Log; // Added this import

class BunnyStorageService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client(
            env('BUNNY_STORAGE_API_KEY'),
            env('BUNNY_STORAGE_ZONE'),
            env('BUNNY_STORAGE_REGION', 'de')
        );
    }

    public function upload($localPath, $remotePath)
    {
        try {
            $this->client->upload($localPath, $remotePath);
            Log::info("Bunny Storage: File uploaded successfully to {$remotePath}");
        } catch (\Exception $e) {
            Log::error("Bunny Storage: File upload failed for {$remotePath}. Error: " . $e->getMessage());
            throw $e; // Re-throw the exception so Filament knows it failed
        }
    }

    public function download($remotePath, $localPath)
    {
        $this->client->download($remotePath, $localPath);
    }

    public function listFiles($path = '')
    {
        return $this->client->listFiles($path);
    }

    public function delete($remotePath)
    {
        $this->client->delete($remotePath);
    }
}