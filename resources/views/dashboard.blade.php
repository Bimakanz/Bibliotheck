<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <span class="mr-3">📚</span>
                Koleksi Buku
            </h1>

            @if($buku->isEmpty())
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">📖</div>
                    <p class="text-gray-500 dark:text-gray-400 text-lg">Tidak ada buku tersedia saat ini</p>
                    <p class="text-gray-400 dark:text-gray-500 text-sm mt-2">Silakan kembali lagi nanti 😊</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($buku as $item)
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden">
                            <div class="relative">
                                @if ($item->sampul)
                                    <img src="{{ asset('storage/' . $item->sampul) }}"
                                         alt="{{ $item->judul }}"
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-gray-600 dark:to-gray-700">
                                        <span class="text-4xl">📘</span>
                                    </div>
                                @endif
                                <div class="absolute top-2 right-2">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        {{ $item->status == 'tersedia' ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">{{ $item->judul }}</h2>
                                <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">
                                    <span class="font-medium">Kategori:</span> {{ $item->kategori }}
                                </p>
                                <a href="{{ route('siswa.buku.show', $item->id) }}"
                                   class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition-colors duration-200 text-center block">
                                   Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
