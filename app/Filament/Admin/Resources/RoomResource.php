<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RoomResource\Pages;
use App\Filament\Admin\Resources\RoomResource\RelationManagers;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Spatie\Activitylog\Models\Activity;
use Filament\Forms\Components\Repeater;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
           ->schema([
                FileUpload::make('image')
                ->label('Room Image')
                ->image()
                ->directory('room-images') // saved in storage/app/public/room-images
                ->required(),
                
                TextInput::make('name')
                    ->label('Room Name')
                    ->required(),

                Textarea::make('description')
                    ->label('Room Description')
                    ->required(),

                TextInput::make('price')
                    ->label('Price')
                    ->numeric()
                    ->prefix('₱')
                    ->required(),

                Select::make('room_type_id')
                ->label('Room Type')
                ->relationship('roomType', 'name')
                ->required(),

                // Repeater::make('images')
                // ->label('Room Images')
                // ->relationship('images') // assumes `hasMany` relationship
                // ->schema([
                //     FileUpload::make('image_path')
                //         ->image()
                //         ->directory('room-images')
                //         ->required(),
                // ])
                // ->columns(1)
                // ->minItems(1)
                // ->createItemButtonLabel('Add Image'),
        
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('images')
                    ->label('Images')
                    ->formatStateUsing(function ($state, $record) {
                        return collect($record->images)
                            ->map(fn($img) => '<img src="' . asset('storage/room-images/' . $img->image_path) . '" class="w-16 h-16 rounded object-cover"/>')
                            ->implode(' ');
                    })
                    ->html(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('price')
                    ->money('PHP')
                    ->sortable(),
                
                TextColumn::make('roomType.name')
                    ->label('Room Type'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc'); // ← Changed from 'name' to 'created_at'
        // Use 'desc' for newest first, or 'asc' for oldest first
    }

     public static function getPages(): array
    {
        return [
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}