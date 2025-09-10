<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
         input:focus {
            outline-color: rgb(91, 50, 1);
            box-shadow: 0 0 0 2px rgb(91, 50, 1);
         }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen"
      style="background-image: url('https://www.danvers-ma.org/wp-content/uploads/2022/06/featured-41-1140x641.jpg');
             background-size: cover;
             background-position: center;">

    <div class="bg-white bg-opacity-60 backdrop-blur-md p-8 rounded-lg shadow-lg w-full max-w-xl">
        <h2
        style="color: rgb(91, 50, 1)"
        class="text-2xl font-bold mb-6 text-center ">Create A New Account </h2>

        <!-- Add enctype for file upload -->
        <form method="POST" action="{{ route('register.store') }}" class="space-y-4" enctype="multipart/form-data">
            @csrf

            {{-- First Name & Last Name --}}
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-gray-700 font-medium">First Name:</label>
                    <input type="text" name="first_name" required
                        class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                    @error('first_name')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex-1">
                    <label class="block text-gray-700 font-medium">Last Name:</label>
                    <input type="text" name="last_name" required
                        class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                    @error('last_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-gray-700 font-medium">Email:</label>
                <input type="email" name="email" required
                    class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-gray-700 font-medium">Password:</label>
                <input type="password" name="password" required
                    class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone & DOB --}}
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-gray-700 font-medium">Phone:</label>
                    <input type="text" name="phone_number"
                        class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                    @error('phone_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex-1">
                    <label class="block text-gray-700 font-medium">Date of Birth:</label>
                    <input type="date" name="DOB"
                        class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                    @error('DOB')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Address --}}
            <div>
                <label class="block text-gray-700 font-medium">Address:</label>
                <input type="text" name="address"
                    class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Country & City --}}
            <div class="flex gap-4">
                <div class="flex-1">
                    <label class="block text-gray-700 font-medium">Country:</label>
                    <input type="text" name="country"
                        class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                    @error('country')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex-1">
                    <label class="block text-gray-700 font-medium">City:</label>
                    <input type="text" name="city"
                        class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                    @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Profile Image --}}
            <div>
                <label class="block text-gray-700 font-medium">Profile Image:</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full mt-1 p-2 border border-gray-300 rounded focus:outline-none">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <button
                style="background-color: rgb(91, 50, 1)"
                type="submit"
                class="w-full text-white font-bold py-2 px-4 rounded focus:outline-none ">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-gray-900">
            Already have an account?
            <a href="{{ route('login') }}"
               style="color: rgb(91, 50, 1); font-weight: 500;"
               class="hover:underline">Login</a>
        </p>
    </div>
</body>
</html>
