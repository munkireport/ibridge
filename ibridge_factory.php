<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Ibridge_model::class, function (Faker\Generator $faker) {

    // Prefer machine catalog from reportdata_factory so colors match the model family
    $machine_name = 'MacBook Pro';
    $machine_model = 'Mac16,1';
    try {
        list($modelcode, $machine_name, $machine_model, $machine_desc, $cpu, $cores, $memory) =
            FakerDataStore::get('ibridge_factory', 'machine');
    } catch (\Throwable $th) {
        // Standalone fallback
    }

    // Colors match ibridge.py DeviceEnclosureColor mapping / Find My image names
    $colorsByFamily = [
        'MacBook Pro' => ['Space Black', 'Silver'],
        'MacBook Air' => ['Midnight', 'Starlight', 'Silver', 'Sky Blue'],
        'iMac' => ['Blue', 'Green', 'Pink', 'Purple', 'Orange', 'Yellow', 'Silver'],
        'Mac mini' => ['Silver'],
        'Mac Studio' => ['Silver'],
        'Mac Pro' => ['Silver'],
    ];
    $colors = $colorsByFamily[$machine_name] ?? ['Silver'];
    $device_color = $faker->randomElement($colors);

    return [
        'boot_uuid' => strtoupper($faker->uuid),
        'build' => $faker->regexify('iBridgeOS[0-9]\.[0-9]'),
        'model_identifier' => $machine_model,
        'model_name' => 'iBridge',
        'ibridge_serial_number' => $faker->regexify('[A-Z0-9]{10,12}'),
        'marketing_name' => 'Apple T2 / Secure Enclave',
        'ibridge_version' => $faker->numerify('#.#.#'),
        'apple_internal' => 'NO',
        'hardware_model' => 'iBridge2,' . $faker->numberBetween(1, 16),
        'region_info' => 'LL/A',
        'os_version' => $faker->numerify('#.#.#'),
        'board_id' => 'Mac-' . strtoupper(bin2hex(random_bytes(8))),
        'model_number' => $faker->regexify('[A-Z][0-9]{3,4}'),
        'device_color' => $device_color,
    ];
});
