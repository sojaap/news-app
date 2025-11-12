<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WartawanResource\Pages;
use App\Filament\Resources\WartawanResource\RelationManagers;
use App\Models\Wartawan;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
// HAPUS: use Illuminate\Database\Eloquent\SoftDeletingScope; 

class WartawanResource extends Resource
{
    protected static ?string $model = Wartawan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Jurnalis';
    protected static ?string $pluralModelLabel = 'Jurnalis';
    protected static ?string $modelLabel = 'Jurnalis';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?int $navigationSort = 1;

    // 🔹 FORM (TIDAK BERUBAH)
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            TextInput::make('nama')
                ->required()
                ->maxLength(255)
                ->label('Nama')
                ->placeholder('Masukkan nama wartawan')
                ->helperText('Maksimal 255 karakter'),

            TextInput::make('email')
                ->required()
                ->email()
                ->label('Email')
                ->placeholder('Masukkan email wartawan')
                ->helperText('Masukkan alamat email yang valid'),

            TextInput::make('phone')
                ->label('No. Telepon')
                ->tel()
                ->placeholder('08xx xxxx xxxx')
                ->helperText('Masukkan nomor telepon yang bisa dihubungi'),
        ]);
    }

    // 🔹 TABLE
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('nama')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('news_count')
                    ->counts('news')
                    ->label('Jumlah Berita')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Terdaftar Sejak')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                // HAPUS: Tables\Filters\TrashedFilter::make(), 
                
                Filter::make('has_news')
                    ->label('Memiliki Berita')
                    ->query(fn (Builder $query) => $query->has('news')),

                Filter::make('no_news')
                    ->label('Belum Ada Berita')
                    ->query(fn (Builder $query) => $query->doesntHave('news')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    // HAPUS: Tables\Actions\ForceDeleteBulkAction::make(),
                    // HAPUS: Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    // 🔹 RELATIONS
    public static function getRelations(): array
    {
        return [
            // FIX KRUSIAL: Menonaktifkan Relasi Manager yang bermasalah.
            // RelationManagers\NewsRelationManager::class,
        ];
    }

    // 🔹 ROUTES / PAGES (TIDAK BERUBAH)
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWartawans::route('/'),
            'create' => Pages\CreateWartawan::route('/create'),
            'edit' => Pages\EditWartawan::route('/{record}/edit'),
        ];
    }

    // 🔹 QUERY
    public static function getEloquentQuery(): Builder
    {
        // FIX KRUSIAL: HAPUS withoutGlobalScopes
        return parent::getEloquentQuery();
    }

    // 🔹 NOTIFIKASI CRUD (TIDAK BERUBAH)
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Wartawan berhasil ditambahkan!';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Data wartawan berhasil diperbarui!';
    }

    protected function getDeletedNotificationTitle(): ?string
    {
        return 'Wartawan telah dihapus.';
    }
}