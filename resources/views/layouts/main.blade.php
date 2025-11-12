 <!DOCTYPE html>
 <html lang="id">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Portal Berita Sederhana</title>
     @vite('resources/css/app.css')
 </head>

 <body class="bg-gray-50 text-gray-800 font-sans">
     
     <nav class="bg-blue-700 shadow-xl p-4 sticky top-0 z-10">
         <div class="container mx-auto flex justify-between items-center">
             <a href="{{ route('news.index') }}" class="text-3xl font-extrabold text-white tracking-wide">
                PORTAL BERITA
             </a>
             <div class="text-white text-sm hidden sm:block">
                 Berita Terbaru Setiap Hari
             </div>
         </div>
     </nav>
     
     <main class="container mx-auto px-4 py-8">
         @yield('container')
     </main>
 </body>

 </html>