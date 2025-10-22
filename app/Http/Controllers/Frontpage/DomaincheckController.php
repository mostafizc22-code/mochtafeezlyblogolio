<?php

namespace App\Http\Controllers\Frontpage;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class DomaincheckController extends Controller
{
    public function checkDomainAvailability(string $domainName, array $tlds)
    {
        $resellerId = env('RESELLERCLUB_AUTH_USERID'); // Store in .env
        $apiKey = env('RESELLERCLUB_API_KEY'); // Store in .env

        $tldsQuery = implode('&tlds=', $tlds); // Format TLDs for the URL

        $response = Http::get('https://domaincheck.httpapi.com/api/domains/available.json', [
            'auth-userid' => $resellerId,
            'api-key' => $apiKey,
            'domain-name' => $domainName,
            'tlds' => $tlds, // Laravel's Http client handles array parameters automatically
        ]);

        // Alternatively, you can build the URL manually if you prefer:
        // $url = "https://domaincheck.httpapi.com/api/domains/available.json?auth-userid={$resellerId}&api-key={$apiKey}&domain-name={$domainName}&tlds={$tldsQuery}";
        // $response = Http::get($url);

        if ($response->successful()) {
            return $response->json();
        } else {
            // Handle API errors
            return ['error' => 'API request failed', 'details' => $response->body()];
        }
    }
}
