<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>

<body class="bg-gray-100 min-h-screen">

    @include('layouts.navbar')

    <div class="max-w-5xl mx-auto px-4 py-6">

        <div class="bg-white rounded-2xl shadow border border-gray-200 p-5 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">
                Search Results
            </h1>

            <p class="text-gray-500 mt-1">
                Results for:
                <span class="font-bold text-blue-600">
                    {{ $searchTerm ?? request('search') }}
                </span>
            </p>
        </div>

        @if($users->count() > 0)
            <div class="bg-white rounded-2xl shadow border border-gray-200 p-5 mb-6">

                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    Users
                </h2>

                <div class="space-y-3">
                    @foreach($users as $user)
                        <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100">

                            <img src="{{ asset('images/logo.png') }}"
                                class="w-12 h-12 rounded-full object-cover border">

                            <div>
                                <h3 class="font-bold text-gray-900">
                                    {{ $user->name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $user->email }}
                                </p>
                            </div>

                        </div>
                    @endforeach
                </div>

            </div>
        @endif

        @if($posts->count() > 0)
            <div class="bg-white rounded-2xl shadow border border-gray-200 p-5">

                <h2 class="text-xl font-bold text-gray-900 mb-4">
                    Posts
                </h2>

                <div class="space-y-5">
                    @foreach($posts as $post)
                        <div class="border border-gray-200 rounded-2xl overflow-hidden bg-white">

                            <div class="flex items-center gap-3 p-4">

                                <img src="{{ asset('images/logo.png') }}"
                                    class="w-12 h-12 rounded-full object-cover border">

                                <div>
                                    <h3 class="font-bold text-gray-900">
                                        {{ $post->user->name ?? 'Unknown User' }}
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        {{ $post->created_at ? $post->created_at->diffForHumans() : '' }}
                                    </p>
                                </div>

                            </div>

                            @if($post->captions)
                                <div class="px-4 pb-3">
                                    <p class="text-gray-800">
                                        {{ $post->captions }}
                                    </p>
                                </div>
                            @endif

                            @if($post->images && $post->images->count() > 0)
                                @foreach($post->images as $image)
                                    <div class="w-full h-[400px] bg-gray-200 overflow-hidden">
                                        <img src="{{ asset('storage/' . $image->file_path) }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            @endif

                            <div class="px-4 py-3 text-sm text-gray-500 border-t">
                                <span>
                                    {{ $post->likes_count ?? 0 }} Likes
                                </span>

                                <span class="mx-2">·</span>

                                <span>
                                    {{ $post->comments_count ?? 0 }} Comments
                                </span>
                            </div>

                        </div>
                    @endforeach
                </div>

            </div>
        @endif

        @if($users->count() == 0 && $posts->count() == 0)
            <div class="bg-yellow-100 text-yellow-800 rounded-2xl p-5 font-semibold">
                No results found. Try different keywords.
            </div>
        @endif

    </div>

</body>