<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop - Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

    <div class="w-[393px] h-[852px] bg-coffee-light rounded-[40px] shadow-2xl relative overflow-hidden flex flex-col justify-between p-6">
        
        <div class="space-y-4">
            <div class="flex justify-between items-center text-xs text-gray-500">
                <span>08:26</span>
                <div class="space-x-1"><span>📶</span><span>🔋</span></div>
            </div>
            
            <div class="flex justify-between items-center">
    <div class="text-xs font-bold text-coffee-dark">Hi, {{ auth()->user()->name ?? 'Guest' }}</div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="text-[10px] bg-red-100 hover:bg-red-200 text-red-700 px-2 py-1 rounded-full font-semibold transition">
            Logout 🚪
        </button>
    </form>
</div>

            <div class="w-full h-8 bg-coffee-gray rounded-full px-4 flex justify-between items-center text-xs text-gray-400">
                <span>Search coffee...</span>
                <span>🔍</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto my-4 space-y-6">
            <div class="w-20 h-3 bg-coffee-dark mx-auto rounded"></div>

            <div class="flex space-x-4 overflow-x-auto pb-2 scrollbar-none">
                <div class="w-28 h-36 bg-coffee-dark rounded-xl flex-shrink-0 flex items-center justify-center text-white/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="w-28 h-36 bg-coffee-dark rounded-xl flex-shrink-0 flex items-center justify-center text-white/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="w-28 h-36 bg-coffee-dark rounded-xl flex-shrink-0 flex items-center justify-center text-white/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>

            <div class="flex justify-center space-x-1">
                <span class="w-1.5 h-1.5 rounded-full bg-coffee-dark"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-coffee-dark/40"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-coffee-dark/40"></span>
                <span class="w-1.5 h-1.5 rounded-full bg-coffee-dark/40"></span>
            </div>

            <div class="space-y-3">
    @foreach ($products as $product)
    <div class="flex items-center space-x-3">
        <div class="w-10 h-10 bg-coffee-dark rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs overflow-hidden">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        </div>
        <div class="flex-1 bg-coffee-gray h-10 rounded-full px-4 flex flex-col justify-center">
            <div class="text-xs font-bold text-coffee-dark">{{ $product->name }}</div>
            <div class="text-[10px] text-gray-500">Rp {{ number_format($product->price) }}</div>
        </div>
    </div>
    @endforeach
</div>
        </div>

        <div class="space-y-4">
            <div class="w-32 h-1 bg-coffee-dark mx-auto rounded-full"></div>
        </div>
    </div>

</body>
</html>