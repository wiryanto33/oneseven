<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RewardResource\Pages;
use App\Models\Reward;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class RewardResource extends Resource
{
    protected static ?string $model = Reward::class;
    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationGroup = 'Loyalty Program';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Hadiah')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Hadiah')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $state, Forms\Set $set) => $set('slug', Str::slug($state))),

                        Forms\Components\TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->unique(Reward::class, 'slug', ignoreRecord: true),

                        Forms\Components\TextInput::make('points_required')
                            ->label('Poin Dibutuhkan')
                            ->numeric()
                            ->required()
                            ->prefix('Pts'),

                        Forms\Components\TextInput::make('stock')
                            ->label('Stok')
                            ->numeric()
                            ->default(10)
                            ->required(),

                        Forms\Components\TextInput::make('min_purchase_requirement')
                            ->label('Min. Total Belanja User')
                            ->helperText('User harus punya total riwayat belanja sekian Rupiah untuk bisa klaim ini (Opsional)')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        Forms\Components\TextInput::make('badge_label')
                            ->label('Label Badge')
                            ->placeholder('Contoh: Limited, Best Value')
                            ->maxLength(20),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktifkan Hadiah')
                            ->default(true),

                        Forms\Components\FileUpload::make('image')
                            ->label('Gambar Hadiah')
                            ->image()
                            ->directory('rewards')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->square(),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_required')->label('Poin')->sortable()->badge()->color('warning'),
                Tables\Columns\TextColumn::make('stock')->label('Stok')->sortable(),
                Tables\Columns\TextColumn::make('min_purchase_requirement')
                    ->label('Min. Belanja')
                    ->money('IDR'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRewards::route('/'),
            'create' => Pages\CreateReward::route('/create'),
            'edit' => Pages\EditReward::route('/{record}/edit'),
        ];
    }
}
