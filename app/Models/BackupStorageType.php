<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\BackupStorageTypeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([BackupStorageTypeObserver::class])]
class BackupStorageType extends Model
{
  use SoftDeletes;

  protected $table = 'backup_storage_types';

  protected $fillable = [
    'uid',
    'name',
    'slug',
  ];

  protected $casts = [
    'uid'  => 'string',
    'name' => 'string',
    'slug' => 'string',
  ];

  public function storages(): HasMany
  {
    return $this->hasMany(BackupStorage::class, 'type_id');
  }
}
