@extends('layouts.main')

@section('container')
    <h1 class="text-4xl font-extrabold mb-8 text-gray-800 border-b-4 border-blue-500 pb-2">Berita Utama Terbaru</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($news_list as $news)
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col">
                
                <div class="h-48 overflow-hidden">
                    <img 
                        src="https://picsum.photos/800/600?random={{ $news->id }}" 
                        alt="{{ $news->judul }}" 
                        class="w-full h-full object-cover transform hover:scale-105 transition duration-500"
                    >
                </div>
                
                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-xl font-bold mb-3 leading-tight">
                        <a href="{{ route('news.show', $news->id) }}" class="text-gray-900 hover:text-blue-600 transition duration-150">
                            {{ $news->judul }}
                        </a>
                    </h2>
                    
                    <p class="text-sm text-gray-500 mb-4 border-b pb-3">
                        Oleh: <span class="font-medium text-blue-600">{{ $news->wartawan->nama }}</span> | {{ $news->created_at->format('d M Y') }}
                    </p>
                    
                    <p class="text-gray-700 mb-5 flex-grow">
                        {{ Str::limit($news->ringkasan, 120, '...') }}
                    </p>
                    
                    <a href="{{ route('news.show', $news->id) }}" class="mt-auto text-blue-500 hover:text-blue-700 font-semibold inline-flex items-center">
                        Baca Selengkapnya
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection