<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Berita';
    protected static ?string $pluralModelLabel = 'Berita';
    protected static ?string $modelLabel = 'Berita';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Detail Berita')
                ->schema([
                    // Dropdown Wartawan
                    Select::make('wartawan_id')
                        ->label('Wartawan')
                        ->relationship('wartawan', 'nama')
                        ->required(),
                    
                      // Field baru: Kategori
                    Select::make('kategori')
                        ->label('Kategori')
                         ->options([
                            'politik' => 'Politik',
                            'ekonomi' => 'Ekonomi',
                            'olahraga' => 'Olahraga',
                            'teknologi' => 'Teknologi',
            ])
            ->required(),    

                    // Input Judul
                    TextInput::make('judul')
                        ->label('Judul Berita')
                        ->required(),

                    // Input Ringkasan
                    TextInput::make('ringkasan')
                        ->label('Ringkasan')
                        ->required(),

                    // Editor Isi
                    RichEditor::make('isi')
                        ->label('Isi Berita')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('wartawan.nama')
                    ->label('Nama Wartawan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('judul')
                    ->label('Judul Berita')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ringkasan')
                    ->label('Ringkasan')
                    ->limit(50)
                    ->sortable(),

                TextColumn::make('isi')
                    ->label('Isi Berita')
                    ->limit(50)
                    ->sortable(),
            ])
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                
                TextColumn::make('wartawan.nama')
                    ->label('Nama Wartawan')
                    ->searchable()
                    ->sortable(),
                
                // ... columns lainnya
                
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                // Tables\Filters\TrashedFilter::make(),
                 SelectFilter::make('wartawan_id')
                    ->label('Filter by Wartawan')
                    ->relationship('wartawan', 'nama'),
                ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
