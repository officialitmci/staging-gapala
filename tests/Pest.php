<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

uses(Tests\TestCase::class, Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->beforeEach(function () {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        \Livewire\Livewire::flushState();

        \App\Models\PawnScheme::firstOrCreate(
            ['code' => 'hps_grade_based'],
            ['name' => 'hps grade based', 'description' => 'default']
        );

        \App\Models\PawnScheme::firstOrCreate(
            ['code' => 'gold_weight_based'],
            ['name' => 'gold weight based', 'description' => 'default']
        );
    })
    ->afterEach(function () {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        \Livewire\Livewire::flushState();
    })
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

function createTestWilayah(): array
{
    $now = now();

    $provinceCode = 'PROV-' . uniqid();
    $cityCode = 'CITY-' . uniqid();
    $subdistrictCode = 'SUB-' . uniqid();
    $villageCode = 'VIL-' . uniqid();

    $provinceId = \Illuminate\Support\Facades\DB::table('provinces')->insertGetId([
        'name' => 'Provinsi Test',
        'code' => $provinceCode,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $cityId = \Illuminate\Support\Facades\DB::table('cities')->insertGetId([
        'name' => 'Kota Test',
        'code' => $cityCode,
        'province_code' => $provinceCode,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $subdistrictId = \Illuminate\Support\Facades\DB::table('subdistricts')->insertGetId([
        'name' => 'Kecamatan Test',
        'code' => $subdistrictCode,
        'city_code' => $cityCode,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $villageId = \Illuminate\Support\Facades\DB::table('villages')->insertGetId([
        'name' => 'Kelurahan Test',
        'code' => $villageCode,
        'subdistrict_code' => $subdistrictCode,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    return [
        'province' => ['id' => $provinceId, 'code' => $provinceCode],
        'city' => ['id' => $cityId, 'code' => $cityCode],
        'subdistrict' => ['id' => $subdistrictId, 'code' => $subdistrictCode],
        'village' => ['id' => $villageId, 'code' => $villageCode],
    ];
}

function createTestAddress(array $wilayah, array $overrides = []): int
{
    $now = now();

    return \Illuminate\Support\Facades\DB::table('addresses')->insertGetId(array_merge([
        'province_id' => $wilayah['province']['id'],
        'city_id' => $wilayah['city']['id'],
        'subdistrict_id' => $wilayah['subdistrict']['id'],
        'village_id' => $wilayah['village']['id'],
        'nomer_rumah' => 'RT 01/RW 01 No 1',
        'postal_code' => '12345',
        'created_by' => null,
        'updated_by' => null,
        'deleted_at' => null,
        'created_at' => $now,
        'updated_at' => $now,
    ], $overrides));
}
