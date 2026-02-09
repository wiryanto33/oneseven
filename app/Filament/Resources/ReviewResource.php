<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star'; // Icon Bintang
    protected static ?string $navigationGroup = 'Management'; // Group menu
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Ulasan')
                    ->schema([
                        // Pilih User (Pembeli)
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label('Nama Pelanggan')
                            ->searchable()
                            ->preload()
                            ->required(),

                        // Pilih Produk
                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'name')
                            ->label('Produk')
                            ->searchable()
                            ->preload()
                            ->required(),

                        // Rating (1-5 Bintang)
                        Forms\Components\Select::make('rating')
                            ->label('Rating Bintang')
                            ->options([
                                1 => '⭐ 1 - Sangat Buruk',
                                2 => '⭐⭐ 2 - Buruk',
                                3 => '⭐⭐⭐ 3 - Cukup',
                                4 => '⭐⭐⭐⭐ 4 - Bagus',
                                5 => '⭐⭐⭐⭐⭐ 5 - Sempurna',
                            ])
                            ->required()
                            ->native(false),

                        // Status Tampil/Sembunyi
                        Forms\Components\Toggle::make('is_visible')
                            ->label('Tampilkan di Website?')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger'),

                        // Isi Komentar
                        Forms\Components\Textarea::make('comment')
                            ->label('Komentar')
                            ->rows(3)
                            ->columnSpanFull(),

                        // Upload Gambar Testimoni
                        Forms\Components\FileUpload::make('images')
                            ->label('Foto Testimoni')
                            ->image()
                            ->multiple() // Karena kolom database JSON
                            ->directory('review-images') // Folder penyimpanan
                            ->columnSpanFull()
                            ->panelLayout('grid'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Nama User
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // Nama Produk
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable()
                    ->limit(30),

                // Rating (Badge Warna)
                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 5 => 'success', // Hijau
                        $state >= 4 => 'info',    // Biru
                        $state >= 3 => 'warning', // Kuning
                        default => 'danger',      // Merah
                    })
                    ->formatStateUsing(fn (string $state): string => $state . ' ⭐')
                    ->sortable(),

                // Komentar (Disingkat)
                Tables\Columns\TextColumn::make('comment')
                    ->label('Komentar')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),

                // Toggle Visible Langsung di Tabel
                Tables\Columns\ToggleColumn::make('is_visible')
                    ->label('Tampil'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc') // Urutkan dari yang terbaru
            ->filters([
                // Filter berdasarkan Rating
                Tables\Filters\SelectFilter::make('rating')
                    ->options([
                        5 => '5 Bintang',
                        4 => '4 Bintang',
                        3 => '3 Bintang',
                        2 => '2 Bintang',
                        1 => '1 Bintang',
                    ]),

                // Filter Status Tampil
                Tables\Filters\TernaryFilter::make('is_visible')
                    ->label('Status Tampil'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
