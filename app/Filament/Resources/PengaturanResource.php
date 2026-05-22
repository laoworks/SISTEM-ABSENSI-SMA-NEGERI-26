<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengaturanResource\Pages;
use App\Models\Pengaturan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class PengaturanResource extends Resource
{
    protected static ?string $model = Pengaturan::class;
    protected static ?string $navigationLabel = 'Pengaturan Aplikasi';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Aplikasi')
                    ->schema([
                        Forms\Components\TextInput::make('value')
                            ->label(function ($record) {
                                if ($record && $record->description) {
                                    return $record->description;
                                }
                                return 'Nilai';
                            })
                            ->required()
                            ->helperText(function ($record) {
                                if ($record && $record->tipe == 'icon') {
                                    return 'Masukkan nama icon Heroicon (contoh: heroicon-o-camera, heroicon-o-user, heroicon-o-academic-cap)';
                                }
                                if ($record && $record->tipe == 'color') {
                                    return 'Pilih warna dengan memilih color picker';
                                }
                                return null;
                            }),
                    ]),

                Forms\Components\Section::make('Upload Logo')
                    ->schema([
                        Forms\Components\FileUpload::make('logo_file')
                            ->label('Upload Logo Baru')
                            ->image()
                            ->directory('logo')
                            ->visibility('public')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->maxSize(1024)
                            ->helperText('Upload logo baru (max 1MB, format: JPG/PNG)')
                            ->visible(function ($record) {
                                return $record && in_array($record->key, ['logo_app', 'logo_small', 'logo_dashboard']);
                            })
                            ->afterStateUpdated(function ($state, callable $set, $record) {
                                if ($state && $record) {
                                    $path = $state->store('logo', 'public');
                                    $set('value', '/storage/' . $path);
                                }
                            }),
                    ]),

                Forms\Components\Section::make('Upload Favicon')
                    ->schema([
                        Forms\Components\FileUpload::make('favicon_file')
                            ->label('Upload Favicon Baru')
                            ->image()
                            ->directory('favicon')
                            ->visibility('public')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->maxSize(512)
                            ->helperText('Upload favicon (max 512KB, ukuran 32x32 atau 64x64)')
                            ->visible(function ($record) {
                                return $record && $record->key == 'favicon';
                            })
                            ->afterStateUpdated(function ($state, callable $set, $record) {
                                if ($state && $record) {
                                    $path = $state->store('favicon', 'public');
                                    $set('value', '/storage/' . $path);
                                }
                            }),
                    ]),

                Forms\Components\Section::make('Warna Aplikasi')
                    ->schema([
                        Forms\Components\ColorPicker::make('value')
                            ->label(function ($record) {
                                if ($record && $record->description) {
                                    return $record->description;
                                }
                                return 'Warna';
                            })
                            ->required()
                            ->visible(function ($record) {
                                return $record && $record->tipe == 'color';
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('description')
                    ->label('Pengaturan')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('value')
                    ->label('Nilai')
                    ->limit(50)
                    ->formatStateUsing(function ($state, $record) {
                        if (!$state) return '-';
                        if ($record && in_array($record->tipe, ['image']) && $state) {
                            return '<img src="' . asset($state) . '" class="object-cover w-10 h-10 rounded">';
                        }
                        if ($record && $record->tipe == 'color' && $state) {
                            return '<div class="w-6 h-6 rounded-full" style="background-color: ' . $state . '"></div>';
                        }
                        if ($record && $record->key == 'icon_app' && $state) {
                            return '<span class="text-blue-500">' . $state . '</span>';
                        }
                        return strlen($state) > 50 ? substr($state, 0, 50) . '...' : $state;
                    }),
                Tables\Columns\IconColumn::make('tipe')
                    ->label('Tipe'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function () {
                        Pengaturan::clearCache();
                        Notification::make()
                            ->title('Pengaturan berhasil diupdate')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('id', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengaturans::route('/'),
            'edit' => Pages\EditPengaturan::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
