<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body
style="background-image: url('https://cc.gov.eg/storage/977/image.jpg');
             background-size: cover;
             background-position: center;"
class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen flex items-center justify-center p-4">

<div class=" bg-white bg-opacity-80 p-1 backdrop-blur-md rounded-2xl shadow-xl overflow-hidden w-full max-w-4xl">

        <div
        style="background-color: rgba(91, 51, 1, 0.637)"
        class="p-8 text-center rounded-2xl">
            <h2 class="text-3xl font-bold text-white mb-2">My Profile</h2>
            <p class="text-blue-100">View and manage your personal information</p>
        </div>

        <!-- Profile content -->
        <div class="">
            <div class="flex flex-col rounded-2xl md:flex-row items-center md:items-start gap-8 bg-opacity-30 backdrop-blur-md">

                <div class="flex-shrink-0 p-2">
                @php
                    $imagePath = $user->image && file_exists(storage_path('app/public/images/users/' . $user->image))
                                ? 'storage/images/users/' . $user->image
                                : 'storage/images/users/default-profile.jpg';
                @endphp

                <img src="{{ asset($imagePath) }}"
                    alt="User Image"
                    class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-lg">


                </div>

                <!-- User information -->
                <div class="flex-grow p-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">First Name</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->first_name }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">Last Name</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->last_name }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-envelope text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">Email Address</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->email }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-phone text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">Phone Number</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->phone_number ?? '-' }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-calendar text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">Date of Birth</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->DOB ?? '-' }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">Address</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->address ?? '-' }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-globe text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">Country</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->country ?? '-' }}</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border mt-2 border-gray-300">
                            <div class="flex items-center mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-building text-blue-600"></i>
                                </div>
                                <h3 class="ml-3 font-semibold text-gray-700">City</h3>
                            </div>
                            <p class="text-gray-900 pl-11">{{ $user->city ?? '-' }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
