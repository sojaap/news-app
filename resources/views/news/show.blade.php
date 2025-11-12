@extends('layouts.main')

@section('container')
    <div class="lg:flex lg:space-x-8">
        
        <article class="lg:w-3/4 bg-white p-8 rounded-xl shadow-2xl border-t-4 border-blue-600 mb-8 lg:mb-0">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-gray-900 leading-tight">{{ $news->judul }}</h1>

           <p class="text-lg text-gray-500 mb-6 border-b pb-4">
            Oleh: <span class="font-bold text-blue-600">{{ $news->wartawan->nama }}</span> | Dipublikasikan pada: <span class="font-bold">{{ $news->getFormattedDateAttribute() }}</span>
        </p>
            
            <div class="mb-8 rounded-xl overflow-hidden shadow-xl">
                <img 
                    src="https://picsum.photos/1200/500?random={{ $news->id }}" 
                    alt="Gambar Ilustrasi Berita: {{ $news->judul }}" 
                    class="w-full h-full object-cover"
                >
            </div>
            
            <div class="text-gray-800 leading-relaxed text-lg space-y-6 mb-10">
                <p>{{ $news->isi }}</p> 
            </div>

            <section class="mt-12 pt-6 border-t border-gray-200">
                <h2 class="text-3xl font-bold mb-8 text-gray-800">Komentar ({{ $news->komentar->count() }})</h2>

                <div class="space-y-6 mb-10">
                    @forelse ($news->komentar as $komentar)
                        <div class="bg-gray-50 p-5 rounded-xl border-l-4 border-blue-400 shadow-inner">
                            <div class="flex justify-between items-center mb-2">
                                <p class="font-bold text-lg text-blue-700">{{ $komentar->nama }}</p>
                                <p class="text-sm text-gray-500">{{ $komentar->getFormattedDateAttribute() }}</p>
                            </div>
                            <p class="text-gray-700">{{ $komentar->isi }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Jadilah yang pertama berkomentar!</p>
                    @endforelse
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <h3 class="text-2xl font-semibold mb-6 text-gray-800 border-b pb-3">Tinggalkan Komentar</h3>

                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                            <p class="font-bold">Berhasil!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <form action="{{ route('komentar.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="news_id" value="{{ $news->id }}">

                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 font-medium mb-2">Nama Anda:</label>
                            <input type="text" id="name" name="name" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="comment" class="block text-gray-700 font-medium mb-2">Komentar:</label>
                            <textarea id="comment" name="comment" rows="5" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('comment') border-red-500 @enderror" required>{{ old('comment') }}</textarea>
                            @error('comment')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 w-full md:w-auto">
                            Kirim Komentar
                        </button>
                    </form>
                </div>
            </section>
        </article>

        <div class="lg:w-1/4">
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-gray-300">
    <h3 class="text-xl font-bold mb-4 text-gray-800">Tentang Penulis</h3>
    <p class="text-gray-700 mb-2 font-bold">{{ $news->wartawan->nama }}</p>
    <p class="text-sm text-gray-500">{{ $news->wartawan->email }}</p>
</div>
        </div>
    </div>
    
    <div class="mt-8 text-center">
        <a href="{{ route('news.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium text-lg bg-white p-3 rounded-lg shadow-md hover:shadow-lg transition duration-300">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda Berita
        </a>
    </div>
@endsection