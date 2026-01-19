<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Usuarios';

    protected static ?string $modelLabel = 'Usuário';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Cadastros';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                FileUpload::make('avatar_url')
                    ->columnSpanFull()
                    ->label('Avatar')
                    ->disk('public')
                    ->directory('avatars')
                    ->visibility('public')
                    ->image()

                    // 🔁 URL → PATH (para o editar funcionar)
                    ->formatStateUsing(function ($state) {
                        if (! $state) {
                            return null;
                        }

                        return str_replace(
                            Storage::disk('public')->url(''),
                            '',
                            $state
                        );
                    })

                    // 💾 GARANTE QUE SALVA SÓ O PATH
                    ->dehydrateStateUsing(function ($state) {
                        if (! $state) {
                            return null;
                        }

                        return str_replace(
                            Storage::disk('public')->url(''),
                            '',
                            $state
                        );
                    })

                    // 🗑️ DELETA O ARQUIVO ANTIGO QUANDO TROCAR
                    ->deleteUploadedFileUsing(function ($file) {
                        Storage::disk('public')->delete($file);
                    })
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxFileSize(2048),

                TextInput::make('name')
                    ->columnSpanFull()
                    ->label('Nome')
                    ->required(),
                TextInput::make('email')
                    ->columnSpanFull()
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Senha')
                    ->password()
                    ->helperText('Deixe em branco para manter a senha atual')
                    ->required(fn (string $context) => $context === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null),

                Select::make('is_admin')
                    ->label('Cargo')
                    ->options([
                        1 => 'Administrador',
                        0 => 'Usuário',
                    ])
                    ->default(0)
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('avatar_url')
                    ->label('')
                    ->width(50)
                    ->disk('public')
                    ->default('https://www.gravatar.com/avatar/00000000000000000000000000000000?d=mp&f=y')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nome')
                    ->grow()
                    ->description(fn (User $record): ?string => $record->email)
                    ->searchable(),
                IconColumn::make('is_admin')
                    ->label('Administrador')
                    ->boolean(),

                /*TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),*/

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])

            ->recordActions([
                EditAction::make()->label('Editar')
                    ->hidden(! Auth::user()->is_admin),

                DeleteAction::make()->label('Deletar')
                    ->hidden(fn (User $record) => $record->id === auth()->id() || Auth::user()->is_admin),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsers::route('/'),
        ];
    }
}
