<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\BackupStorageType;

class BackupStorageTypeObserver
{
  public function creating(BackupStorageType $backupStorageType): void
  {
    if (empty($backupStorageType->uid)) {
      $backupStorageType->uid = uuid7();
    }
  }

  public function updating(BackupStorageType $backupStorageType): void
  {
    if (empty($backupStorageType->uid)) {
      $backupStorageType->uid = uuid7();
    }
  }

  public function created(BackupStorageType $backupStorageType): void
  {
    $this->_log('Created', $backupStorageType);
  }

  public function updated(BackupStorageType $backupStorageType): void
  {
    $this->_log('Updated', $backupStorageType);
  }

  public function deleted(BackupStorageType $backupStorageType): void
  {
    $this->_log('Deleted', $backupStorageType);
  }

  public function restored(BackupStorageType $backupStorageType): void
  {
    $this->_log('Restored', $backupStorageType);
  }

  public function forceDeleted(BackupStorageType $backupStorageType): void
  {
    $this->_log('Force Deleted', $backupStorageType);
  }

  private function _log(string $event, BackupStorageType $backupStorageType): void
  {
    saveActivityLog([
      'event'        => $event,
      'model'        => 'Backup Storage Type',
      'subject_type' => BackupStorageType::class,
      'subject_id'   => $backupStorageType->id,
    ], $backupStorageType);
  }
}
