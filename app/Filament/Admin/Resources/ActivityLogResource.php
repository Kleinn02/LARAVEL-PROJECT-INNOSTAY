<?php

namespace App\Filament\Admin\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;
use App\Models\Room;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;
    protected static ?string $navigationIcon = 'heroicon-o-eye';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 99;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Usually not needed for logs
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Model')
                    ->formatStateUsing(fn ($state) => $state ? class_basename($state) : 'N/A')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('Item')
                    ->url(function (Activity $record) {
                        if ($record->subject_type === \App\Models\Room::class) {
                            return \App\Filament\Admin\Resources\RoomResource::getUrl('edit', ['record' => $record->subject_id]);
                        }
                        return null;
                    })
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Action')
                    ->wrap(),

                Tables\Columns\TextColumn::make('event')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),

                // Tables\Columns\TextColumn::make('properties.old')
                //     ->label('Before')
                //     ->formatStateUsing(fn ($state) => static::formatProperties($state))
                //     ->html()
                //     ->toggleable(isToggledHiddenByDefault: true),

                // Tables\Columns\TextColumn::make('properties.attributes')
                //     ->label('After')
                //     ->formatStateUsing(fn ($state) => static::formatProperties($state))
                //     ->html()
                //     ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('causer.name')
                    ->label('User')
                    ->placeholder('System'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('M j, Y H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('subject_type')
                    ->label('Model Type')
                    ->options([
                        \App\Models\Room::class => 'Rooms',
                        \App\Models\Booking::class => 'Bookings',
                        // Add other tracked models
                    ]),

                Tables\Filters\SelectFilter::make('event')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),

                // Tables\Filters\Filter::make('date_range')
                //     ->form([
                //         Forms\Components\DatePicker::make('date_from'),
                //         Forms\Components\DatePicker::make('date_until'),
                //     ])
                //     ->query(function ($query, array $data) {
                //         return $query
                //             ->when($data['date_from'],
                //                 fn ($q) => $q->where('created_at', '>=', $data['date_from'])
                //             )
                //             ->when($data['date_until'],
                //                 fn ($q) => $q->where('created_at', '<=', $data['date_until'])
                //             );
                //     }),
            ])
            ->actions([
                /*Tables\Actions\ViewAction::make()
                    ->modalHeading('Activity Details')
                    ->modalContent(fn (Activity $record) => view(
                        'filament.pages.activity-log-details',
                        ['record' => $record]
                    )),*/
            ]);
    }

   protected static function formatProperties(mixed $properties): string
    {
        if (empty($properties)) {
            return '<span class="text-gray-500">No data</span>';
        }

        if (is_string($properties)) {
            return htmlspecialchars($properties);
        }

        if (is_array($properties)) {
            return collect($properties)
                ->map(fn ($value, $key) => sprintf(
                    '<div class="flex space-x-2">
                        <span class="font-medium">%s:</span>
                        <span>%s</span>
                    </div>',
                    htmlspecialchars($key),
                    is_array($value) ? htmlspecialchars(json_encode($value)) : htmlspecialchars($value)
                ))
                ->implode('');
        }

        return '<span class="text-gray-500">Invalid data format</span>';
    }

        public static function getPages(): array
        {
            return [
                'index' => \App\Filament\Admin\Resources\ActivityLogResource\Pages\ListActivityLogs::route('/'),
            ];
        }
}