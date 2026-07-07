<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name ?? 'User Profile' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body>
    @include('layouts.navbar')
    <div>
        <h2 class="flex justify-center font-extrabold text-4xl mt-10">
            PROFILE
        </h2>
        <p class="flex justify-center text-3xl text-gray-600 text-center mt-2">
            {{ $user->name ?? 'User' }} <br> {{ $user->email ?? 'Email not available' }}
        </p>
        <img src="{{ asset('images/logo.png') }}" alt="Profile Image"
            class="w-40 h-40 rounded-full mt-5 mx-auto object-cover border-4 border-blue-600 border-8 shadow-lg">
        <h2 class="flex justify-center font-extrabold text-4xl mt-10">
            Post
        </h2>
        <div class="space-y-5 mt-6">

    @if($posts->isEmpty())

        <div class="bg-white rounded-2xl shadow p-6 text-center text-gray-500">
            No posts available.
        </div>

    @else

        @foreach ($posts as $post)

            <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">

                <div class="flex items-center gap-3 p-4">

                    <img src="{{ asset('images/logo.png') }}"
                        alt="Profile Image"
                        class="w-12 h-12 rounded-full object-cover border">

                    <div>
                        <h3 class="font-bold text-gray-900">
                            {{ $user->name ?? 'User' }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $post->created_at ? $post->created_at->diffForHumans() : 'Just now' }}
                        </p>
                    </div>

                </div>

                @if($post->captions)
                    <div class="px-4 pb-3">
                        <p class="text-gray-800 text-lg">
                            {{ $post->captions }}
                        </p>
                    </div>
                @endif

                @if($post->images->count() > 0)
                    @foreach($post->images as $image)
                        <div class="w-full max-h-[500px] overflow-hidden bg-gray-200">
                            <img src="{{ asset('storage/' . $image->file_path) }}"
                                alt="Post Image"
                                class="w-full h-full object-cover">
                        </div>
                    @endforeach
                @endif

            </div>

        @endforeach

    @endif

</div>
    </div>
</body>

</html>