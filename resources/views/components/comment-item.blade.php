<div id="commentItem-{{ $comment->id }}" class="flex gap-3">

    <img src="{{ asset('images/logo.png') }}" alt="User Image"
        class="w-10 h-10 rounded-full object-cover border">

    <div class="flex-1">

        <div class="bg-gray-100 rounded-2xl px-4 py-3">

            <div class="flex justify-between items-center gap-2">

                <h3 class="font-bold text-gray-900">
                    {{ $comment->user->name ?? 'Unknown User' }}
                </h3>

                <span class="text-xs text-gray-500">
                    {{ $comment->created_at ? $comment->created_at->diffForHumans() : '' }}
                </span>

            </div>

            <p class="text-gray-800 mt-1">
                {{ $comment->comments }}
            </p>

        </div>

        <div class="flex items-center gap-4 mt-1 ml-3 text-sm text-gray-500">

            <button type="button"
                data-comment-id="{{ $comment->id }}"
                class="commentLikeBtn font-bold hover:underline {{ $comment->liked_by_me ? 'text-blue-500' : 'text-gray-500' }}">

                <i class="fa-solid fa-thumbs-up"></i>

                <span>
                    Like
                </span>
            </button>

            <span>
                <span id="commentLikeCount-{{ $comment->id }}">
                    {{ $comment->likes_count ?? 0 }}
                </span>
                Likes
            </span>

            <span>
                {{ $comment->created_at ? $comment->created_at->format('jS F') : '' }}
            </span>

        </div>

    </div>

</div>