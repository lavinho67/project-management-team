<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Key Recovery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #FAFAF8; }
        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-serif font-bold text-[#1a1a18] mb-2 tracking-tight">Key Recovery</h1>
            <p class="text-[#6b6860] font-light text-sm">Initiate secure password reset protocol</p>
        </div>

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-sm mb-6 shadow-sm text-xs">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-sm mb-6 shadow-sm">
                <ul class="list-disc list-inside text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card -->
        <div class="bg-white border border-[#E8E4DC] rounded-sm p-8 shadow-sm">
            <div class="mb-8 text-xs text-[#6b6860] leading-relaxed">
                {{ __('Provide your registered email address to receive a secure link for credential synchronization.') }}
            </div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Email Address</label>
                    <input type="email" name="email" class="w-full bg-[#FAFAF8] border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-3 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition @error('email') border-red-500 @enderror" value="{{ old('email') }}" placeholder="example@mail.com" required autofocus>
                </div>

                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="w-full bg-[#1a1a18] text-[#FAFAF8] text-[10px] uppercase tracking-widest font-bold px-4 py-3.5 rounded-sm shadow-sm hover:-translate-y-0.5 transition-transform flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i> Send recovery link
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mt-8">
            <p class="text-xs text-[#6b6860]">Remember your credentials? <a href="{{ route('login') }}" class="font-bold text-[#1a1a18] hover:underline border-b border-[#1a1a18] pb-0.5">Return to Login</a></p>
        </div>
    </div>
</body>
</html>

