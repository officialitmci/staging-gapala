<?php

namespace App\Imports;

use App\Models\Subdistrict;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SubdistrictImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Subdistrict([
            "name" => $row["kec_nama"] ?? null,
            "code" => $row["kec_kode"] ?? null,
            "city_code" => $row["kabkot_kode"] ?? null,
        ]);
    }

    public function chunkSize(): int
    {
        return 2000;
    }

    public function batchSize(): int
    {
        return 2000;
    }
}
