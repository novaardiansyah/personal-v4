<?php

namespace Database\Seeders;

use App\Models\BackupStorageType;
use Illuminate\Database\Seeder;

class BackupStorageTypeSeeder extends Seeder
{
  public function run(): void
  {
    $types = [
      [
        'name' => 'Server',
        'slug' => 'server',
      ],
      [
        'name' => 'Storage',
        'slug' => 'storage',
      ],
    ];

    foreach ($types as $type) {
      BackupStorageType::updateOrCreate(
        ['slug' => $type['slug']],
        ['name' => $type['name']]
      );
    }
  }
}
