<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="bg-gray-200 min-h-screen">

    @include('layouts.navbar')

    <div class="max-w-2xl mx-auto py-6 px-4">

        <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">

            <!-- Post Header -->
            <div class="flex items-center gap-3 p-4">

                <img src="{{ asset('images/logo.png') }}" alt="Profile Image"
                    class="w-12 h-12 rounded-full object-cover border">

                <div>
                    <h2 class="font-bold text-lg text-gray-900">
                        {{ $post->user->name ?? 'Unknown User' }}
                    </h2>

                    <p class="text-sm text-gray-500">
                        {{ $post->created_at ? $post->created_at->diffForHumans() : '' }}
                    </p>
                </div>

            </div>

            <!-- Caption -->
            @if ($post->captions)
                <div class="px-4 pb-3">
                    <p class="text-gray-800">
                        {{ $post->captions }}
                    </p>
                </div>
            @endif

            <!-- Images -->
            @if ($post->images->count() > 0)
                @foreach ($post->images as $image)
                    <img src="{{ asset('storage/' . $image->file_path) }}" alt="Post Image"
                        class="w-full max-h-[500px] object-cover">
                @endforeach
            @endif

            <!-- Counts -->
            <div class="flex justify-between items-center px-4 py-3 text-gray-500 text-sm border-b">

                <p>
                    <i class="fa-solid fa-thumbs-up text-blue-500"></i>
                    {{ $post->likes_count ?? 0 }} Likes
                </p>

                <p>
                    {{ $post->comments_count ?? 0 }} Comments · {{ $post->shares_count ?? 0 }} Shares
                </p>

            </div>

            <!-- Comments -->
            <div class="p-4 space-y-4">

                <h3 class="font-bold text-lg text-gray-900">
                    Comments
                </h3>

                @forelse ($post->comments as $comment)

                    <div class="flex gap-3">

                        <img src="{{ asset('images/logo.png') }}" alt="User Image"
                            class="w-10 h-10 rounded-full object-cover border">

                        <div class="flex-1">

                            <div class="bg-gray-100 rounded-2xl px-4 py-3">

                                <div class="flex justify-between items-center gap-2">

                                    <h4 class="font-bold text-gray-900">
                                        {{ $comment->user->name ?? 'Unknown User' }}
                                    </h4>

                                    <span class="text-xs text-gray-500">
                                        {{ $comment->created_at ? $comment->created_at->diffForHumans() : '' }}
                                    </span>

                                </div>

                                <p class="text-gray-800 mt-1">
                                    {{ $comment->comments }}
                                </p>

                            </div>

                        </div>

                    </div>

                @empty

                    <p class="text-center text-gray-500">
                        No comments yet.
                    </p>

                @endforelse

            </div>

        </div>

    </div>

</body>
</html>