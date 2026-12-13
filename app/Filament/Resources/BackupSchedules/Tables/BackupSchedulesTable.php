<?php

/*
 * Project Name: personal-v4
 * File: BackupSchedulesTable.php
 * Created Date: 08 Sep 2025, 10:49
 *
 * Author: Nova Ardiansyah admin@novaardiansyah.id
 * Website: https://novaardiansyah.id
 * MIT License: https://github.com/novaardiansyah/personal-v4/blob/main/LICENSE
 *
 * Copyright (c) 2026 Nova Ardiansyah, Org
 */

namespace App\Filament\Resources\BackupSchedules\Tables;

use App\Enums\BackupScheduleIntervalUnit;
use App\Enums\BackupType;
use App\Filament\Resources\BackupSchedules\Actions\BackupNowAction;
use App\Filament\Resources\BackupSchedules\Actions\DisableBulkAction;
use App\Filament\Resources\BackupSchedules\Actions\EnableDisableAction;
use App\Filament\Resources\BackupSchedules\Actions\ReplicateAction;
use App\Filament\Resources\BackupSchedules\Actions\SyncBackupAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BackupSchedulesTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('index')
          ->rowIndex()
          ->label('#'),
        TextColumn::make('uid')
          ->label('UID')
          ->searchable()
          ->copyable()
          ->badge()
          ->toggleable(isToggledHiddenByDefault: true),
				TextColumn::make('name')
					->label('Name')
					->searchable()
					->toggleable(),
				TextColumn::make('server.name')
					->label('Server')
					->badge()
					->copyable()
					->toggleable(),
				TextColumn::make('type')
					->label('Type')
					->badge()
					->toggleable(),
				TextColumn::make('drivers')
					->label('Drivers')
					->toggleable(isToggledHiddenByDefault: true),
				TextColumn::make('database_name')
					->label('Database Name')
					->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('source_path')
          ->label('Source Path')
          ->limit(35)
          ->tooltip(fn($state) => $state)
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('include')
          ->label('Include')
          ->badge()
          ->separator(', ')
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('exclude')
          ->label('Exclude')
          ->badge()
          ->separator(', ')
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('local_destination_path')
          ->label('Local Path')
          ->limit(35)
          ->tooltip(fn($state) => $state)
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('r2_destination_path')
          ->label('Cloud Destination Path')
          ->limit(35)
          ->tooltip(fn($state) => $state)
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('storage.name')
          ->label('Storage')
          ->badge()
          ->copyable()
          ->toggleable(),
        IconColumn::make('keep_local_backup')
          ->label('Keep Local Backup')
          ->boolean()
          ->toggleable(isToggledHiddenByDefault: true),
        IconColumn::make('is_sync_cloud')
          ->label('Sync Cloud')
          ->boolean()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('interval')
          ->label('Interval')
          ->getStateUsing(fn($record) => "Every {$record->interval_value} {$record->interval_unit?->getLabel()}")
          ->badge()
          ->color('info')
          ->toggleable(),
        TextColumn::make('count_backup')
          ->label('Count')
          ->getStateUsing(fn($record) => "{$record->count_backup}/{$record->max_count_backup}")
          ->badge()
          ->sortable()
          ->toggleable(),
        TextColumn::make('sum_file_size')
          ->label('Total Size')
          ->formatStateUsing(fn($state) => sizeFormat(floatval($state)))
          ->sortable()
          ->toggleable(),
        IconColumn::make('is_enabled')
          ->label('Enabled')
          ->boolean()
          ->toggleable(),
        TextColumn::make('next_backup_at')
          ->label('Next Backup At')
          ->dateTime('M d, Y H:i')
					->sinceTooltip()
          ->sortable()
          ->toggleable(),
        TextColumn::make('last_backup_at')
          ->label('Last Backup At')
          ->dateTime('M d, Y H:i')
					->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('created_at')
          ->dateTime()
					->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('updated_at')
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
        TextColumn::make('deleted_at')
          ->dateTime()
					->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        SelectFilter::make('server_id')
          ->label('Server')
          ->relationship('server', 'name', fn ($query) => $query->whereHas('type', fn ($q) => $q->where('slug', 'server')))
          ->native(false)
          ->searchable()
          ->preload(),
        SelectFilter::make('storage_id')
          ->label('Storage')
          ->relationship('storage', 'name', fn ($query) => $query->whereHas('type', fn ($q) => $q->where('slug', 'storage')))
          ->native(false)
          ->searchable()
          ->preload(),
        SelectFilter::make('type')
          ->label('Type')
          ->options(BackupType::class)
          ->native(false),
        SelectFilter::make('interval_unit')
          ->label('Interval Unit')
          ->options(BackupScheduleIntervalUnit::class)
          ->native(false),
        TrashedFilter::make()
          ->native(false),
      ])
      ->defaultSort('updated_at', 'desc')
      ->recordAction(null)
      ->recordUrl(null)
      ->recordActions([
        ActionGroup::make([
          ViewAction::make(),
          EditAction::make(),
          BackupNowAction::make(),
          SyncBackupAction::make(),
          EnableDisableAction::make(),
          ReplicateAction::make(),
          DeleteAction::make(),
          ForceDeleteAction::make(),
          RestoreAction::make(),
        ]),
      ])
      ->toolbarActions([
        BulkActionGroup::make([
          BackupNowAction::makeBulk(),
          DisableBulkAction::make(),
          DeleteBulkAction::make(),
          ForceDeleteBulkAction::make(),
          RestoreBulkAction::make(),
        ]),
      ]);
  }
}
