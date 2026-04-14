<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HasilTindakanResource\Pages;
use App\Models\HasilTindakan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HasilTindakanResource extends Resource
{
    protected static ?string $model = HasilTindakan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Utama')
                    ->schema([
                        Forms\Components\Select::make('reservasi_id')
                            ->label('Pilih Reservasi Pasien')
                            ->relationship('reservasi', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->pasien->name} - Tanggal: {$record->tgl_reservasi}")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $reservasi = \App\Models\DataReservasi::find($state);
                                if ($reservasi) {
                                    $set('pasien_id', $reservasi->pasien_id);
                                    $set('dokter_id', $reservasi->dokter_id);
                                }
                            }),

                        Forms\Components\Select::make('pasien_id')
                            ->relationship('pasien', 'name')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\Select::make('dokter_id')
                            ->relationship('dokter', 'name')
                            ->disabled()
                            ->dehydrated(),
                    ])->columns(3),

                Forms\Components\Section::make('Detail Tindakan & Medis')
                    ->schema([
                        Forms\Components\TextInput::make('asesment')
                            ->required(),
                        Forms\Components\TextInput::make('jenis_treatment')
                            ->required(),
                        Forms\Components\RichEditor::make('diagnosa_dokter')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Saran Tindakan')
                    ->schema([
                        Forms\Components\RichEditor::make('resep_homecare')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Log Teknis & Foto')
                    ->schema([
                        Forms\Components\FileUpload::make('foto_before')
                            ->label('Foto Sebelum')
                            ->image()
                            ->directory('treatment-photos')
                            ->visibility('public')
                            ->imageEditor()
                            ->required(),

                        Forms\Components\FileUpload::make('foto_after')
                            ->label('Foto Sesudah')
                            ->image()
                            ->directory('treatment-photos')
                            ->visibility('public')
                            ->imageEditor(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('pasien.name')
                    ->label('Pasien')
                    ->searchable(),

                Tables\Columns\TextColumn::make('asesment')
                    ->label('Asesment')
                    ->limit(20),

                Tables\Columns\TextColumn::make('jenis_treatment')
                    ->label('Treatment')
                    ->badge()
                    ->color('success'),

                Tables\Columns\ImageColumn::make('foto_before')
                    ->label('Before')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\ImageColumn::make('foto_after')
                    ->label('After')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('reservasi.status')
                    ->label('Status')
                    ->badge(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    protected function afterCreate(): void
    {
        $record = $this->record;
        $record->reservasi->update([
            'status' => 'checkout'
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHasilTindakans::route('/'),
            'create' => Pages\CreateHasilTindakan::route('/create'),
            'edit' => Pages\EditHasilTindakan::route('/{record}/edit'),
        ];
    }
}
