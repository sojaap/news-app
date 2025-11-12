<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentResource\Pages;
use App\Models\Komentar; 
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action; // Import untuk Action kustom (link)

class CommentResource extends Resource
{
    // Menggunakan Model yang benar sesuai permintaan Anda
    protected static ?string $model = Komentar::class; 

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';
    protected static ?string $navigationLabel = 'Komentar';
    protected static ?string $pluralModelLabel = 'Komentar';
    protected static ?string $modelLabel = 'Komentar';
    protected static ?string $navigationGroup = 'Content';

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom 1: Judul Berita (dari Relasi 'news')
                TextColumn::make('news.judul')
                    ->label('Judul Berita')
                    ->searchable()
                    ->sortable()
                    // Opsional: Jadikan judul berita bisa diklik untuk navigasi ke halaman edit komentar
                    ->toggleable(isToggledHiddenByDefault: true), // Menyembunyikan di tampilan default
                    
                // Kolom 2: Nama Komentator (MENGGUNAKAN FIELD 'nama')
                TextColumn::make('nama') 
                    ->label('Nama Komentator')
                    ->searchable()
                    ->sortable(),

                // Kolom 3: Isi Komentar (MENGGUNAKAN FIELD 'isi')
                TextColumn::make('isi') 
                    ->label('Isi Komentar')
                    ->limit(100)
                    ->wrap()
                    ->searchable(),

                // Kolom Waktu Dibuat
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('news_id')
                    ->label('Berita')
                    ->relationship('news', 'judul'),
            ])
            ->actions([
                // AKSI BARU: Link untuk melihat berita terkait
                Action::make('view_news')
                    ->label('Lihat Berita')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->tooltip('Lihat berita terkait di halaman edit')
                    // Menggunakan NewsResource::getUrl untuk link ke halaman Edit Berita
                   ->url(fn (Komentar $record): string => 
                            \App\Filament\Resources\NewsResource::getUrl('edit', ['record' => $record->news_id])
                        )
                    ->openUrlInNewTab(), // Buka di tab baru

                // Aksi Hapus yang sudah ada
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc'); 
    }

    public static function getPages(): array
    {
        return [
            // Pastikan Page Class ini ada di folder CommentResource/Pages
            'index' => Pages\ListComments::route('/'),
        ];
    }
}