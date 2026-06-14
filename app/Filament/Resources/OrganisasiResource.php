<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrganisasiResource\Pages;
use App\Filament\Resources\OrganisasiResource\RelationManagers;
use App\Models\Organisasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class OrganisasiResource extends Resource
{
    protected static ?string $model = Organisasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'HMSI';
	protected static ?string $navigationLabel = 'Profil';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()->columnSpanFull()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()->columnSpanFull()
                    ->readOnly()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('profil')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('visi')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('misi')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('sejarah')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('filosofi')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('arti_logo')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('gambar_struktur')
                    ->columnSpanFull(),
                Forms\Components\RichEditor::make('profil_website')
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('logo')
                    ->required()->image()->imageEditor()->visibility('public')
                    ->columnSpan('full'),
                Forms\Components\Select::make('status')
                    ->options([
						'Non Aktif' => 'Non Aktif',
						'Aktif' => 'Aktif',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->visibility('public'),
                Tables\Columns\TextColumn::make('nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrganisasis::route('/'),
            'create' => Pages\CreateOrganisasi::route('/create'),
            'view' => Pages\ViewOrganisasi::route('/{record}'),
            'edit' => Pages\EditOrganisasi::route('/{record}/edit'),
        ];
    }
}
