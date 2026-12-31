<?php
namespace App\Services;

use App\Models\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class ClientService
{
    public function getClients(array $data)
    {
        $query = Client::query();

        foreach (['cli_full_name', 'cli_dni', 'cli_phone'] as $field) {
            $query->when($data[$field] ?? null, function ($query, $value) use ($field) {
                $query->where($field, 'like', "%{$value}%");
            });
        }

        return $query->paginate(10)->withQueryString();

    }

    public function checkDni($dni){

        $apiKey = config('services.dni.api_key');
        $url = "https://dniruc.apisperu.com/api/v1/dni/{$dni}";

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}"
        ])->get($url);

        if ($response->successful()) {
            return $response->json();
        }

        return null;

    }

    public function createClient(array $data)
    {
        return Client::create([
            'cli_full_name' => $data['cliFullName'],
            'cli_dni' => $data['cliDni'],
            'cli_phone' => $data['cliPhone'],
            'cli_departament' => $data['cliDepartament'],
            'cli_province' => $data['cliProvince'],
            'cli_district' => $data['cliDistrict'],
            'cli_address' => $data['cliAddress'],
            'cli_file_dni' => isset($data['cliFileDni'])
                ? $data['cliFileDni']->store('client-documents', 'public')
                : null,
            'cli_slug' => Str::slug($data['cliFullName'] . '-' . $data['cliDni']),
        ]);
    }


}


?>
