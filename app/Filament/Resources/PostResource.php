<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use FilamentTiptapEditor\TiptapEditor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $label = 'Postingan';

    protected static ?string $pluralLabel = 'Postingan';

    protected static ?string $navigationLabel = 'Postingan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        fn (
                            string $operation,
                            $state,
                            Forms\Set $set,
                        ) => $operation === 'create'
                            ? $set('slug', Str::slug($state))
                            : null,
                    ),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled(
                        fn (string $operation): bool => $operation === 'edit',
                    ),
                TiptapEditor::make('content')
                    ->label('Konten')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('excerpt')
                    ->label('Kutipan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                FileUpload::make('cover_image')
                    ->label('Gambar Sampul')
                    ->image()
                    ->directory('post-cover-images')
                    ->columnSpanFull(),
                TextInput::make('video_url')
                    ->label('URL Video')
                    ->url()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'draft' => 'Draf',
                        'published' => 'Diterbitkan',
                        'archived' => 'Diarsipkan',
                    ])
                    ->required()
                    ->default('draft'),
                DateTimePicker::make('published_at')
                    ->label('Waktu Terbit')
                    ->default(now()),
                Select::make('categories')
                    ->label('Kategori')
                    ->multiple()
                    ->relationship('categories', 'name')
                    ->preload()
                    ->searchable(),
                Select::make('tags')
                    ->multiple()
                    ->relationship('tags', 'name')
                    ->preload()
                    ->searchable(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('cover_image')
                    ->label('Gambar Sampul'),
                TextColumn::make('status')
                    ->badge()
                    ->color(
                        fn (string $state): string => match ($state) {
                            'draft' => 'gray',
                            'published' => 'success',
                            'archived' => 'warning',
                        },
                    )
                    ->searchable()
                    ->sortable(),
                TextColumn::make('author.name')
                    ->label('Penulis')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Waktu Terbit')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                DeleteAction::make()
                    ->before(function (DeleteAction $action, Post $record) {
                        if ($record->isUsedInMenu()) {
                            Notification::make()
                                ->danger()
                                ->title('Postingan Digunakan')
                                ->body('Postingan ini tidak dapat dihapus karena sedang digunakan oleh sebuah menu.')
                                ->send();

                            $action->halt();
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function (Collection $records) {
                            $usedPosts = [];
                            foreach ($records as $record) {
                                if ($record->isUsedInMenu()) {
                                    $usedPosts[] = $record->title;
                                }
                            }

                            if (count($usedPosts) > 0) {
                                Notification::make()
                                    ->danger()
                                    ->title('Beberapa Postingan Tidak Dapat Dihapus')
                                    ->body('Postingan berikut digunakan oleh menu: '.implode(', ', $usedPosts))
                                    ->send();

                                return;
                            }

                            $records->each->delete();
                            Notification::make()
                                ->success()
                                ->title('Postingan yang dipilih telah dihapus.')
                                ->send();
                        }),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
