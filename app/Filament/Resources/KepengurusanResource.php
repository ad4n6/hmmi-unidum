<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KepengurusanResource\Pages;
use App\Filament\Resources\KepengurusanResource\RelationManagers;
use App\Models\Kepengurusan;
use App\Models\Periode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class KepengurusanResource extends Resource
{
    protected static ?string $model = Kepengurusan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'HMSI';
	protected static ?string $navigationLabel = 'Kepengurusan';

	public static function getEloquentQuery(): Builder
	{
		$periode =  Periode::where('status','Aktif')->first();
		return parent::getEloquentQuery()
			->where('periode_id',$periode->id)
			->orderBy('id','desc');
	}
	

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('jabatan')
                    ->required()->columnSpanFull()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()->columnSpanFull()
                    ->readOnly()
                    ->maxLength(255),
                Forms\Components\Select::make('periode_id')
                    ->relationship('periode', 'nama')->columnSpanFull()
                    ->required(),
                Forms\Components\Select::make('mahasiswa_id')
                    ->relationship('mahasiswa', 'nama')->columnSpanFull()
                    ->required(),
                Forms\Components\Textarea::make('detail_jabatan')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('level1')
                    ->required()
                    ->integer()
                    ->default(0),
                Forms\Components\TextInput::make('level2')
                    ->required()
                    ->integer()
                    ->default(0),
                Forms\Components\TextInput::make('level3')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('periode.nama')
                    ->sortable(),
                Tables\Columns\TextColumn::make('mahasiswa.nama')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jabatan')
                    ->searchable(),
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
            'index' => Pages\ListKepengurusans::route('/'),
            'create' => Pages\CreateKepengurusan::route('/create'),
            'view' => Pages\ViewKepengurusan::route('/{record}'),
            'edit' => Pages\EditKepengurusan::route('/{record}/edit'),
        ];
    }
}
