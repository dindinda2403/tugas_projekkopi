<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop - Detail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

    <div class="w-[393px] h-[852px] bg-coffee-light rounded-[40px] shadow-2xl relative overflow-hidden flex flex-col justify-between p-8">
        
        <div class="flex justify-between items-center text-xs text-gray-500">
            <span>08:26</span>
            <div class="space-x-1"><span>📶</span><span>🔋</span></div>
        </div>

        <div class="mt-4 flex-1 space-y-4">
            <div class="w-16 h-4 bg-coffee-dark rounded"></div>
            <div class="w-32 h-4 bg-coffee-dark rounded"></div>
            <div class="w-20 h-2 bg-coffee-dark rounded"></div>

            <div class="w-full h-64 bg-coffee-dark rounded-2xl flex items-center justify-center text-white/40">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>

            <div class="flex justify-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-coffee-dark"></span>
                <span class="w-2 h-2 rounded-full bg-coffee-dark/40"></span>
                <span class="w-2 h-2 rounded-full bg-coffee-dark/40"></span>
                <span class="w-2 h-2 rounded-full bg-coffee-dark/40"></span>
            </div>

            <hr class="border-coffee-dark">
            <hr class="border-coffee-dark w-3/4">
        </div>

        <div class="space-y-4 mb-4">
            <a href="{{ route('home') }}" class="block w-full py-3 bg-coffee-dark text-center text-white font-semibold rounded-full shadow">Next</a>
            <div class="w-32 h-1 bg-coffee-dark mx-auto rounded-full"></div>
        </div>
    </div>

</body>
</html>