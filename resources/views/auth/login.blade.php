<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>

        input:focus {
            outline-color: rgb(91, 50, 1);
            box-shadow: 0 0 0 2px rgb(91, 50, 1);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen"
      style="background-image: url('https://www.danvers-ma.org/wp-content/uploads/2022/06/featured-41-1140x641.jpg');
             background-size: cover;
             background-position: center;">

    <div class="bg-white bg-opacity-60 backdrop-blur-md p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center" style="color: rgb(91, 50, 1)">Login</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <label class="block text-gray-700 font-medium">Email:</label>
                <input type="email" name="email" required
                       class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-gray-700 font-medium">Password:</label>
                <input type="password" name="password" required
                       class="w-full mt-1 p-2 border mb-5 border-gray-300 rounded focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full text-white font-bold py-2 px-6 rounded"
                    style="background-color: rgb(91, 50, 1);">
                Login
            </button>
        </form>

        <p class="mt-4 text-center text-gray-00">
            Don't have an account?
            <a href="{{ route('register') }}"
            style="color: rgb(91, 50, 1) ; font-weight: 500;"
            class="text-blue-500 hover:underline">Register here</a>
        </p>
    </div>
</body>
</html>
