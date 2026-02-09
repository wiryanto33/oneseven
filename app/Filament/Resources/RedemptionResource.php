<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RedemptionResource\Pages;
use App\Models\Redemption;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RedemptionResource extends Resource
{
    protected static ?string $model = Redemption::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationGroup = 'Loyalty Program';
    protected static ?string $navigationLabel = 'Validasi Penukaran';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Penukaran')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Transaksi')
                            ->disabled(),

                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label('User')
                            ->disabled(),

                        Forms\Components\Select::make('reward_id')
                            ->relationship('reward', 'title')
                            ->label('Hadiah')
                            ->disabled(),

                        Forms\Components\TextInput::make('points_spent')
                            ->label('Poin Terpakai')
                            ->disabled(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Disetujui',
                                'shipped' => 'Dikirim',
                                'rejected' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\Textarea::make('admin_note')
                            ->label('Catatan Admin')
                            ->placeholder('Contoh: No Resi pengiriman hadiah')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('User')->searchable(),
                Tables\Columns\TextColumn::make('reward.title')->label('Hadiah'),
                Tables\Columns\TextColumn::make('points_spent')->label('Poin')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'approved' => 'info',
                        'shipped' => 'success',
                        'rejected' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRedemptions::route('/'),
            'edit' => Pages\EditRedemption::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Penukaran hanya bisa dibuat oleh User, Admin hanya edit/validasi
    }
}
