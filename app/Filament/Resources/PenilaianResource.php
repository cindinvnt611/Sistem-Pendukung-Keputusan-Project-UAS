<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PenilaianResource\Pages;
use App\Models\Penilaian;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PenilaianResource extends Resource
{
    protected static ?string $model = Penilaian::class;

    protected static ?string $navigationLabel = 'Penilaian';

    protected static ?string $pluralModelLabel = 'Penilaian';

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Input Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. Pilih dulu ini mau menilai sepatu apa:
                Forms\Components\Select::make('alternatif_id')
                    ->relationship('alternatif', 'nama_sepatu')
                    ->label('Pilih Sepatu yang Akan Dinilai')
                    ->required()
                    ->columnSpanFull(),

                // 2. Jurus pamungkas: Otomatis bikin kotak input sesuai jumlah kriteria di DB!
                Forms\Components\Section::make('Masukkan Nilai Untuk Semua Kriteria')
                    ->description('Isi angka langsung untuk kelima kriteria di bawah ini:')
                    ->schema(function () {
                        // Ambil semua data kriteria dari database
                        $kriterias = \App\Models\Kriteria::all();
                        
                        return $kriterias->map(function ($kriteria) {
                            return Forms\Components\TextInput::make("input_nilai.{$kriteria->id}")
                                ->label("{$kriteria->nama} ({$kriteria->kode_kriteria})") // Nampilin nama & kode kriteria
                                ->numeric()
                                ->required();
                        })->toArray();
                    })
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('alternatif.nama_sepatu')
                    ->label('Alternatif')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('kriteria.nama')
                    ->label('Kriteria')
                    ->sortable(),
                Tables\Columns\TextInputColumn::make('nilai')
                    ->label('Nilai Mentah')
                    ->rules(['required', 'numeric'])
                    ->sortable(),
            ])
            ->defaultSort('alternatif.nama_sepatu', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('alternatif_id')
                    ->relationship('alternatif', 'nama_sepatu')
                    ->label('Filter Sepatu'),
            ])
            ->actions([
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPenilaians::route('/'),
            'create' => Pages\CreatePenilaian::route('/create'),
            'edit' => Pages\EditPenilaian::route('/{record}/edit'),
        ];
    }
}