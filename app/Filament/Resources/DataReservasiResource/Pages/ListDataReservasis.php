<?php

namespace App\Filament\Resources\DataReservasiResource\Pages;

use App\Filament\Resources\DataReservasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDataReservasis extends ListRecords
{
    protected static string $resource = DataReservasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    public function getHeading(): string
    {
        return 'Data Reservasi Pasien';
    }

    public function getBreadcrumbs(): array
    {
        return [
            // Gunakan getUrl() dari resource-nya sendiri
            static::$resource::getUrl() => 'Data Reservasi',
            'index' => 'Daftar Data Reservasi',
        ];
    }

}
