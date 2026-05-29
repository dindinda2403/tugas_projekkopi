<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop - Splash</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

    <div class="w-[393px] h-[852px] bg-coffee-brand rounded-[40px] shadow-2xl relative overflow-hidden flex flex-col justify-between p-8 text-center text-white">
        
        <div class="flex justify-between items-center text-xs opacity-80">
            <span>08:26</span>
            <div class="space-x-1"><span>📶</span><span>🔋</span></div>
        </div>

        <div class="my-auto flex flex-col items-center justify-center">
            <svg class="w-24 h-24 mb-4 text-coffee-dark" fill="currentColor" viewBox="0 0 24 24">
                <path d="M2 21h18v-2H2v2M20 8h-2V5h2v3M4 19h12v-4H4v4m0-6h12V9H4v4m0-6h12V5H4v4m16-1c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-4v5h4z"/>
            </svg>
            <h1 class="text-3xl font-serif font-bold text-coffee-dark">Coffee Shop</h1>
            <p class="text-sm text-coffee-dark/80 italic">The Loft Cafe</p>
        </div>

        <div class="space-y-3 mb-4">
            <a href="{{ route('signup') }}" class="block w-full py-3 bg-white text-coffee-dark font-semibold rounded-full shadow">Get Started</a>
            <a href="{{ route('signup') }}" class="block w-full py-3 bg-coffee-dark text-white font-semibold rounded-full shadow">Log In</a>
        </div>

        <div class="w-32 h-1 bg-coffee-dark mx-auto rounded-full"></div>
    </div>

</body>
</html>