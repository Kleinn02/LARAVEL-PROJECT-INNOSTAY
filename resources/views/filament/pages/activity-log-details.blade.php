<x-filament::page>
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold">{{ $record->description }}</h2>
                <p class="text-sm text-gray-500">
                    {{ $record->created_at->format('M j, Y \a\t H:i:s') }}
                    @if($record->causer)
                        • By {{ $record->causer->name }}
                    @endif
                </p>
            </div>
            <x-filament::badge :color="match ($record->event) {
                'created' => 'success',
                'updated' => 'info',
                'deleted' => 'danger',
                default => 'gray',
            }">
                {{ ucfirst($record->event) }}
            </x-filament::badge>
        </div>

        {{-- Changes Section --}}
        <div class="bg-dark rounded-lg shadow overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200">
                {{-- Old Values --}}
                <div class="p-4">
                    <h3 class="font-medium text-gray-700 mb-3">Before Changes</h3>
                    @if(empty($record->properties['old']))
                        <p class="text-gray-500 italic">No data</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($record->properties['old'] as $key => $value)
                                <li class="flex items-start space-x-2">
                                    <span class="font-medium text-gray-600">{{ $key }}:</span>
                                    <span class="break-all">{{ is_array($value) ? json_encode($value) : $value }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- New Values --}}
                <div class="p-4">
                    <h3 class="font-medium text-gray-700 mb-3">After Changes</h3>
                    @if(empty($record->properties['attributes']))
                        <p class="text-gray-500 italic">No data</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($record->properties['attributes'] as $key => $value)
                                <li class="flex items-start space-x-2">
                                    <span class="font-medium text-gray-600">{{ $key }}:</span>
                                    <span class="break-all">{{ is_array($value) ? json_encode($value) : $value }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- Metadata --}}
        <div class="bg-dark rounded-lg shadow p-4">
            <h3 class="font-medium text-gray-700 mb-3">Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p><strong>Model:</strong> {{ class_basename($record->subject_type) }}</p>
                    <p><strong>Item ID:</strong> {{ $record->subject_id }}</p>
                </div>
                
            </div>
        </div>
    </div>
</x-filament::page>