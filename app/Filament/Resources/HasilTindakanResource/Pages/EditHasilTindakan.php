<?php

namespace App\Filament\Resources\HasilTindakanResource\Pages;

use App\Filament\Resources\HasilTindakanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHasilTindakan extends EditRecord
{
    protected static string $resource = HasilTindakanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
