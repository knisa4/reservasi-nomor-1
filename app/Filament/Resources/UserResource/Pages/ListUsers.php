<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getHeading(): string
    {
        return 'Data Pengguna';
    }

    public function getBreadcrumbs(): array
    {
        return [
            // Gunakan getUrl() dari resource-nya sendiri
            static::$resource::getUrl() => 'Data Pengguna',
            'index' => 'Daftar Data Pengguna',
        ];
    }
}
