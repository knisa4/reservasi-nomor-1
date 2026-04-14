<?php

namespace App\Filament\Resources\DataPasienResource\Pages;

use App\Filament\Resources\DataPasienResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDataPasiens extends ListRecords
{
    protected static string $resource = DataPasienResource::class;

    protected function getHeaderActions(): array
    {
       return [
        //
        ];
    }

    public function getHeading(): string
    {
        return 'Data Pasien';
    }

    public function getBreadcrumbs(): array
    {
        return [
            // Gunakan getUrl() dari resource-nya sendiri
            static::$resource::getUrl() => 'Data Pasien',
            'index' => 'Daftar Data Pasien',
        ];
    }
}
