<?php

namespace App\Filament\Pengurus\Resources;

use App\Filament\Pengurus\Resources\BlogResource\Pages;
use App\Filament\Pengurus\Resources\BlogResource\RelationManagers;
use App\Models\Blog;
use App\Models\Mahasiswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Post';

	public static function getEloquentQuery(): Builder
	{
		$id_mhs =  Mahasiswa::where('user_id',auth()->user()->id)->firstOrFail();
		return parent::getEloquentQuery()->where('mahasiswa_id',$id_mhs->id)->orderBy('id','desc');
	}
    public static function getNavigationBadge(): ?string
    {
		$id_mhs =  Mahasiswa::where('user_id',auth()->user()->id)->firstOrFail();
        return parent::getEloquentQuery()->where('mahasiswa_id',$id_mhs->id)->count();
    }

    public static function form(Form $form): Form
    {
		$id_mhs =  Mahasiswa::where('user_id',auth()->user()->id)->firstOrFail();
        return $form
            ->schema([
                Forms\Components\Select::make('kategori_blog_id')
                    ->relationship('kategori_blog', 'nama')
                    ->required(),
                Forms\Components\Select::make('mahasiswa_id')
                    ->relationship('mahasiswa', 'nama')->label('Penulis')
                    ->required(),
                Forms\Components\TextInput::make('judul')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan('full')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->readOnly()
                    ->maxLength(255)
                    ->columnSpan('full'),
                Forms\Components\FileUpload::make('thumbnail')
                    ->required()->visibility('public')
					->image()->imageEditor()
                    ->columnSpan('full'),
                Forms\Components\Textarea::make('isi_singkat')
                    ->rows(5)
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('file')
					->label('Berkas untuk di download')
                    ->visibility('public')
                    ->columnSpan('full'),
                Forms\Components\TextInput::make('youtube_url')
                    ->maxLength(255),
                Forms\Components\Select::make('featured')
                    ->options([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ]),   
                Forms\Components\Select::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Published' => 'Published',
                    ]),
                    
                Forms\Components\RichEditor::make('isi_lengkap')
                    ->required()
                    ->columnSpan('full'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kategori_blog.nama')->label('Kategori')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('thumbnail'),
                Tables\Columns\TextColumn::make('judul')
                    ->searchable(),
                Tables\Columns\TextColumn::make('dilihat')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('trending')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('featured'),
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
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'view' => Pages\ViewBlog::route('/{record}'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
