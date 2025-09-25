<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Filament\Resources\BookResource\RelationManagers;
use App\Models\Book;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
             ->schema([
            Forms\Components\TextInput::make('judul')
                ->label('Judul Buku')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('isbn')
                ->label('ISBN')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('penulis')
                ->label('Penulis')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('penerbit')
                ->label('Penerbit')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('category')
                ->label('Kategori')
                ->options([
                    'pendidikan' => 'Pendidikan',
                    'sosial'     => 'Sosial',
                    'religi'     => 'Religi',
                    'hiburan'    => 'Hiburan',
                    'teknologi'  => 'Teknologi',
                ])
                ->required(),
             Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'tersedia' => 'Tersedia',
                    'dipinjam'     => 'Dipinjam'])
                ->required(),

            Forms\Components\FileUpload::make('cover')
                ->label('Cover Buku')
                ->directory('covers')
                ->disk('public')
                ->image()
                ->required(false)

        ]);
    }

    public static function table(Table $table): Table
    {
          return $table
        ->columns([
            Tables\Columns\TextColumn::make('judul')
                ->label('Judul')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('isbn')
                ->label('ISBN')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('penulis')
                ->label('Penulis')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('penerbit')
                ->label('Penerbit')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('status')
                ->label('Status')
                ->badge() // biar tampilannya kayak label warna
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Ditambahkan')
                ->dateTime('d M Y H:i'),
            Tables\Columns\ImageColumn::make('cover')
                ->label('Cover')
                ->square(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')
                ->label('Kategori')
                ->options([
                    'pendidikan' => 'Pendidikan',
                    'sosial'     => 'Sosial',
                    'religi'     => 'Religi',
                    'hiburan'    => 'Hiburan',
                    'teknologi'  => 'Teknologi',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
