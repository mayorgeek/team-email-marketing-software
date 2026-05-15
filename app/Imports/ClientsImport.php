<?php

namespace App\Imports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ClientsImport implements ToModel, WithHeadingRow
{
    public function __construct(protected int $userId) {}

    public function model(array $row): Client
    {
        return new Client([
            'user_id' => $this->userId,
            'name' => $row['name'] ?? null,
            'email' => $row['email'] ?? null,
            'phone' => $row['phone'] ?? null,
            'website' => $row['website'] ?? null,
            'company' => $row['company'] ?? null,
            'address' => $row['address'] ?? null,
            'city' => $row['city'] ?? null,
            'state' => $row['state'] ?? null,
            'zip' => $row['zip'] ?? null,
            'country' => $row['country'] ?? null,
            'custom_fields' => $this->extractCustomFields($row),
        ]);
    }

    protected function extractCustomFields(array $row): array
    {
        $known = ['name', 'email', 'phone', 'website', 'company', 'address', 'city', 'state', 'zip', 'country'];
        $custom = [];

        foreach ($row as $key => $value) {
            if (!in_array($key, $known) && !empty($value)) {
                $custom[$key] = $value;
            }
        }

        return $custom;
    }
}
