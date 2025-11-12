<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($this->getTableRecords() as $record)
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow border border-gray-200 dark:border-gray-700">
                <!-- Gambar Produk -->
                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 overflow-hidden">
                    @if($record->image)
                        @php
                            $imagePath = $record->image;
                            if (str_starts_with($imagePath, 'storage/') || str_starts_with($imagePath, '/storage/')) {
                                $imageUrl = asset($imagePath);
                            } else {
                                $imageUrl = \Illuminate\Support\Facades\Storage::url($imagePath);
                            }
                        @endphp
                        <img src="{{ $imageUrl }}" 
                             alt="{{ $record->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                
                <!-- Konten Card -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                        {{ $record->name }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">
                        {{ $record->description ?? 'Tidak ada deskripsi' }}
                    </p>
                    
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm text-yellow-500 dark:text-yellow-500">
                            Stok: <span class="font-medium">{{ $record->stock }}</span>
                        </span>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex justify-between items-center">
                    <span class="text-lg font-bold text-green-600 dark:text-green-400 mt-2">
                            Rp. {{ number_format($record->price, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('filament.admin.resources.items.edit', $record) }}" 
                           class="text-center px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-900 transition">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    @if($this->getTableRecords()->hasPages())
        <div class="mt-6">
            {{ $this->getTableRecords()->links() }}
        </div>
    @endif
</x-filament-panels::page>