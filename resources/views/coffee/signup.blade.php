<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop - Sign Up</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

    <div class="w-[393px] h-[852px] bg-coffee-light rounded-[40px] shadow-2xl relative overflow-hidden flex flex-col justify-between p-8">
        
        <div class="flex justify-between items-center text-xs text-gray-500">
            <span>08:26</span>
            <div class="space-x-1"><span>📶</span><span>🔋</span></div>
        </div>

        <div class="my-auto">
            <h2 class="text-2xl font-bold text-coffee-dark text-center mb-8">Sign Up</h2>
            
            @if ($errors->any())
                <div class="mb-4 text-xs text-red-600 bg-red-100 p-2 rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Full Name" required
                    class="w-full h-12 bg-coffee-gray rounded-full px-5 text-sm text-coffee-dark placeholder-gray-400 border-none focus:ring-2 focus:ring-coffee-brand">
                
                <input type="email" name="email" placeholder="Email Address" required
                    class="w-full h-12 bg-coffee-gray rounded-full px-5 text-sm text-coffee-dark placeholder-gray-400 border-none focus:ring-2 focus:ring-coffee-brand">
                
                <input type="password" name="password" placeholder="Password" required
                    class="w-full h-12 bg-coffee-gray rounded-full px-5 text-sm text-coffee-dark placeholder-gray-400 border-none focus:ring-2 focus:ring-coffee-brand">

                <div class="text-center pt-2">
                    <button type="submit" class="w-full py-3 bg-coffee-dark text-white font-semibold rounded-full shadow hover:bg-coffee-brand transition">
                        Register
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mb-4">
            <p class="text-xs text-gray-500">Already have an account? <a href="#" class="text-coffee-brand font-bold">Log In</a></p>
        </div>

        <div class="w-32 h-1 bg-coffee-dark mx-auto rounded-full"></div>
    </div>

</body>
</html>