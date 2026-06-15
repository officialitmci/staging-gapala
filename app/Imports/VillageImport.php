<?php

namespace App\Imports;

use App\Models\Village;
use App\Models\Subdistrict;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class VillageImport implements
    ToModel,
    WithHeadingRow,
    WithChunkReading,
    WithBatchInserts
{
    public function model(array $row)
    {
        $kecKode = isset($row["kec_kode"]) ? trim($row["kec_kode"]) : null;

        return new Village([
            "name" => $row["desa_nama"] ?? null,
            "code" => $row["desa_kode"] ?? null,
            "subdistrict_code" => $kecKode,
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
