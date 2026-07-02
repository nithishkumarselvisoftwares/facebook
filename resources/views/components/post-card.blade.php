<div id="postCard-{{ $post->id }}"
    data-post-id="{{ $post->id }}"
    class="postViewCard bg-white rounded-2xl shadow-md border border-gray-200 w-full overflow-hidden">


    <div class="flex items-center gap-3 p-4">
        <img src="{{ asset('images/logo.png') }}" alt="Profile Image"
            class="w-12 h-12 rounded-full object-cover border">

        <div>
            <h2 class="font-bold text-lg text-gray-900">
                {{ $post->user->name ?? 'Unknown User' }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $post->created_at ? $post->created_at->diffForHumans() : 'Just now' }}
            </p>
        </div>
    </div>


    @if ($post->captions)
        <div class="px-4 pb-3">
            <p class="text-gray-800">
                {{ $post->captions }}
            </p>
        </div>
    @endif


    @if ($post->images->count() > 0)
        @foreach ($post->images as $image)
            <div>
                <img src="{{ asset('storage/' . $image->file_path) }}" alt="Post Image"
                    class="w-full max-h-[500px] object-cover">
            </div>
        @endforeach
    @endif

    <div class="flex justify-between items-center px-4 py-3 text-gray-500 text-sm border-b">

        <p>
            <i class="fa-solid fa-thumbs-up text-blue-500"></i>
            <span id="postLikeCount-{{ $post->id }}">
                {{ $post->likes_count ?? 0 }}
            </span>
            Likes
        </p>

        <p>
            <span id="postCommentCount-{{ $post->id }}">
                {{ $post->comments_count ?? 0 }}
            </span>
            Comments ·

            <span id="shareCount-{{ $post->id }}">
                {{ $post->shares_count ?? 0 }}
            </span>
            Shares
        </p>

    </div>
    <div class="grid grid-cols-3 text-gray-600 font-bold">

    
        <button type="button"
            data-post-id="{{ $post->id }}"
            class="postLikeBtn flex items-center justify-center gap-2 py-3 hover:bg-gray-100 w-full {{ $post->liked_by_me ? 'text-blue-500' : 'text-gray-600' }}">

            <i class="{{ $post->liked_by_me ? 'fa-solid' : 'fa-regular' }} fa-thumbs-up"></i>

            <span>
                {{ $post->liked_by_me ? 'Liked' : 'Like' }}
            </span>
        </button>

        <button type="button"
            data-post-id="{{ $post->id }}"
            class="openCommentsBtn flex items-center justify-center gap-2 py-3 hover:bg-gray-100 w-full">
            <i class="fa-regular fa-comment"></i>
            Comment
        </button>

        <!-- Share Button -->
        <button type="button"
            data-post-id="{{ $post->id }}"
            class="shareBtn flex items-center justify-center gap-2 py-3 hover:bg-gray-100 w-full">
            <i class="fa-solid fa-share"></i>
            Share
        </button>

    </div>

    <div id="shareBox-{{ $post->id }}" class="hidden p-4 border-t bg-gray-50">

        <p class="text-sm text-gray-600 mb-2 font-bold">
            Share link
        </p>

        <div class="flex gap-2">

            <input type="text" id="shareInput-{{ $post->id }}"
                class="flex-1 border rounded-xl px-3 py-2 text-sm outline-none"
                readonly>

            <button type="button"
                class="copyShareBtn bg-blue-500 text-white px-4 py-2 rounded-xl font-bold"
                data-post-id="{{ $post->id }}">
                Copy
            </button>

        </div>

        <p id="shareMsg-{{ $post->id }}" class="text-green-600 text-sm font-bold mt-2 hidden">
            Link copied successfully
        </p>

    </div>

</div>