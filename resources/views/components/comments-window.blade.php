<div id="commentsWindow-{{ $post->id }}" class="commentsWindow hidden bg-white h-full flex flex-col">
    <div class="sticky top-0 bg-white z-40 border-b border-gray-300 p-4 flex items-center gap-3">

        <button type="button"
            class="backToColumn3 w-10 h-10 rounded-full hover:bg-gray-100 flex items-center justify-center text-xl">
            <i class="fa-solid fa-arrow-left"></i>
        </button>

        <div>
            <h2 class="font-bold text-xl text-gray-900">
                Comments
            </h2>

            <p class="text-sm text-gray-500">
                Post by {{ $post->user->name ?? 'Unknown User' }}
            </p>
        </div>

    </div>
    <div class="p-4 border-b bg-gray-50">

        <form class="commentForm" data-post-id="{{ $post->id }}">
            @csrf

            <textarea name="comments" rows="2" placeholder="Write a comment..."
                class="commentText w-full p-3 rounded-xl border outline-none resize-none"></textarea>

            <p class="commentError text-red-500 text-sm font-bold mt-1 hidden"></p>

            <div class="flex justify-end mt-2">
                <button type="submit"
                    class="bg-blue-500 text-white px-5 py-2 rounded-xl font-bold">
                    Comment
                </button>
            </div>
        </form>

    </div>
    <div id="commentsList-{{ $post->id }}" class="p-4 space-y-4">

        @forelse ($post->comments as $comment)

            @include('components.comment-item', ['comment' => $comment])

        @empty

            <div id="noComments-{{ $post->id }}" class="text-center text-gray-500 mt-10">
                No comments yet.
            </div>

        @endforelse

    </div>

</div>