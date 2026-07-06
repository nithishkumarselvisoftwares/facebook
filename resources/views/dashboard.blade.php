<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<body class="h-screen overflow-hidden flex flex-col">

    <style>
        html {
            scroll-behavior: smooth;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    @include('layouts.navbar')

    @php
        $posts = $posts ?? collect();
        $people = $people ?? collect();
    @endphp

    <div class="flex flex-1 min-h-0 overflow-hidden">

        <div id="mobileCol1"
            class="w-full lg:w-[300px] xl:w-[430px] shrink-0 bg-gray-200 overflow-y-auto no-scrollbar hidden lg:block pb-20 lg:pb-0">

            <div id="postcreate" class="sticky top-0 z-40 bg-gray-200 p-4">

                <form action="{{ route('posts.store') }}" method="POST" id="postid" enctype="multipart/form-data"
                    class="bg-gray-100 p-5  rounded-3xl shadow-lg w-full">

                    @csrf

                    <input type="hidden" id="editPostId" value="">
                    <input type="hidden" id="updateUrl" value="">

                    <textarea name="captions" id="captions" rows="5"
                        placeholder="What's on your mind, {{ Auth::user()->name ?? 'User' }}?"
                        class="w-full p-5 rounded-3xl bg-white outline-none resize-none text-lg">{{ old('captions') }}</textarea>

                    <p id="texterror" class="mt-2"></p>

                    <div id="previewBox"
                        class="mt-4 hidden relative w-full h-[260px] min-h-[260px] max-h-[260px] overflow-hidden rounded-3xl border bg-gray-300">

                        <button type="button" id="removePreview"
                            class="absolute top-3 right-3 z-20 w-9 h-9 rounded-full bg-black/70 text-white flex items-center justify-center hover:bg-black">
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                        <img id="imagePreview" src="" alt="Selected Image"
                            class="block w-full h-full max-w-full max-h-full object-cover">
                    </div>

                    <div class="flex justify-end items-center gap-4 mt-4">

                        <input type="file" name="image" id="image" class="hidden" accept="image/*">

                        <label for="image"
                            class="cursor-pointer bg-white text-green-500 w-14 h-14 rounded-full flex items-center justify-center text-3xl shadow">
                            <i class="fa-regular fa-images"></i>
                        </label>

                        <button type="submit" id="postSubmitBtn"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-2xl font-bold text-lg">
                            Post
                        </button>

                        <button type="button" id="cancelEditBtn"
                            class="hidden bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-2xl font-bold text-lg">
                            Cancel
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div id="mobileCol2"
            class="flex-1 xl:flex-[3] min-w-0 bg-white overflow-y-auto no-scrollbar w-full pb-20 lg:pb-0">

            <div id="postsList" class="p-4 w-full space-y-5">

                @forelse ($posts as $post)

                    <div id="postCard-{{ $post->id }}" data-post-id="{{ $post->id }}"
                        class="postViewCard bg-white rounded-2xl shadow-md border border-gray-200 w-full overflow-hidden">

                        <div class="flex items-start justify-between gap-3 p-4">

                            <div class="flex items-center gap-3 min-w-0">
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

                            <div class="relative post-dropdown inline-block">

                                <button type="button"
                                    class="post-menu-btn w-9 h-9 flex items-center justify-center rounded-full hover:bg-gray-100 active:bg-gray-200 transition">
                                    <i class="fa-solid fa-ellipsis text-gray-600 text-lg"></i>
                                </button>

                                <div
                                    class="post-menu hidden absolute right-0 mt-2 w-40 sm:w-48 bg-white border border-gray-200 rounded-xl shadow-xl z-50 overflow-hidden">

                                    @if(auth()->check() && auth()->id() == $post->user_id)
                                        <button type="button"
                                            class="edit-post-btn w-full flex items-center gap-2 px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition text-left"
                                            data-post-id="{{ $post->id }}"
                                            data-caption="{{ e($post->captions) }}"
                                            data-image="{{ $post->images->first() ? asset('storage/' . $post->images->first()->file_path) : '' }}"
                                            data-update-url="{{ route('posts.update', ['post_id' => $post->id]) }}">
                                            <i class="fa-solid fa-pen w-4"></i>
                                            <span>Edit</span>
                                        </button>
                                    @endif

                                    @if(auth()->check() && auth()->id() == $post->user_id)
                                        <form action="{{ route('posts.destroy', ['post_id' => $post->id]) }}" method="POST"
                                            class="delete-post-form" data-post-id="{{ $post->id }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition text-left">
                                                <i class="fa-solid fa-trash w-4"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 transition text-left">
                                        <i class="fa-solid fa-flag w-4"></i>
                                        <span>Report</span>
                                    </button>

                                    <button type="button"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition text-left">
                                        <i class="fa-solid fa-ban w-4 text-gray-500"></i>
                                        <span>Block</span>
                                    </button>

                                </div>
                            </div>

                        </div>

                        <div class="px-4 mt-5 pb-3">
                            <p id="postCaption-{{ $post->id }}" class="text-gray-800 postCaption">
                                {{ $post->captions }}
                            </p>
                        </div>

                        @if ($post->images->count() > 0)
                            @foreach ($post->images as $image)
                                <div class="postImageBox w-full h-[500px] overflow-hidden bg-gray-200">
                                    <img id="postImage-{{ $post->id }}"
                                        src="{{ asset('storage/' . $image->file_path) }}"
                                        alt="Post Image"
                                        class="w-full h-full object-cover">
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

                            <button type="button" data-post-id="{{ $post->id }}"
                                class="postLikeBtn flex items-center justify-center gap-2 py-3 hover:bg-gray-100 w-full {{ $post->liked_by_me ? 'text-blue-500' : 'text-gray-600' }}">

                                <i class="{{ $post->liked_by_me ? 'fa-solid' : 'fa-regular' }} fa-thumbs-up"></i>

                                <span>
                                    {{ $post->liked_by_me ? 'Liked' : 'Like' }}
                                </span>
                            </button>

                            <button type="button" data-post-id="{{ $post->id }}"
                                class="openCommentsBtn flex items-center justify-center gap-2 py-3 hover:bg-gray-100 w-full">
                                <i class="fa-regular fa-comment"></i>
                                Comment
                            </button>

                            <button type="button" data-post-id="{{ $post->id }}"
                                data-share-link="{{ url('/posts/' . $post->id) }}"
                                class="shareBtn flex items-center justify-center gap-2 py-3 hover:bg-gray-100 w-full">
                                <i class="fa-solid fa-share"></i>
                                Share
                            </button>

                        </div>

                    </div>

                @empty

                    <div id="noPosts"
                        class="bg-white rounded-2xl shadow-md border border-gray-200 w-full p-6 text-center text-gray-500">
                        No posts yet.
                    </div>

                @endforelse

            </div>

        </div>

        <!-- RIGHT COLUMN / PEOPLE + COMMENTS -->
        <div id="mobileCol3"
            class="w-full lg:w-[280px] xl:w-[360px] shrink-0 bg-gray-200 overflow-y-auto no-scrollbar hidden lg:block pb-20 lg:pb-0">

            <div id="column3Default" class="p-4 flex justify-center">

                <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden w-full max-w-sm">

                    <div class="sticky top-0 bg-white z-30 px-4 py-3 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900">
                            People You May Know
                        </h2>

                        <p class="text-sm text-gray-500">
                            Find and connect with more people
                        </p>
                    </div>

                    <div class="divide-y divide-gray-100">

                        @forelse ($people as $person)

                            <div class="p-4 hover:bg-gray-50 transition">

                                <div class="flex items-center gap-3">

                                    <img src="{{ asset('images/logo.png') }}" alt="Profile Image"
                                        class="w-14 h-14 rounded-full object-cover border border-gray-300">

                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-bold text-gray-900 truncate">
                                            {{ $person->name }}
                                        </h3>

                                        <p class="text-sm text-gray-500 truncate">
                                            Suggested for you
                                        </p>
                                    </div>

                                </div>

                                <div class="grid grid-cols-2 gap-2 mt-3">

                                    <a href="{{ route('profile.show', ['user' => $person->id]) }}"
                                        class="text-center bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl font-bold text-sm">
                                        Visit Profile
                                    </a>

                                    <a href="{{ url('/messages/' . $person->id) }}"
                                        class="text-center bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 rounded-xl font-bold text-sm">
                                        Message
                                    </a>

                                </div>

                            </div>

                        @empty

                            <div class="p-6 text-center text-gray-500">
                                No users found.
                            </div>

                        @endforelse

                    </div>

                    <div class="p-4 border-t border-gray-200 bg-gray-50">
                        @if (method_exists($people, 'links'))
                            {{ $people->links() }}
                        @endif
                    </div>

                </div>

            </div>

            <div id="commentsWindowsArea">

                @foreach ($posts as $post)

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
                                    <button type="submit" class="bg-blue-500 text-white px-5 py-2 rounded-xl font-bold">
                                        Comment
                                    </button>
                                </div>
                            </form>

                        </div>

                        <div id="commentsList-{{ $post->id }}" class="p-4 space-y-4">

                            @forelse ($post->comments as $comment)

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

                                            <button type="button" data-comment-id="{{ $comment->id }}"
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

                            @empty

                                <div id="noComments-{{ $post->id }}" class="text-center text-gray-500 mt-10">
                                    No comments yet.
                                </div>

                            @endforelse

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

    <!-- MOBILE BOTTOM NAV -->
    <div id="mobileBottomNav"
        class="lg:hidden fixed bottom-0 left-0 w-full h-16 bg-white border-t border-gray-200 flex items-center justify-around z-50 shadow-[0_-2px_10px_rgba(0,0,0,0.06)]">

        <button type="button"
            class="mobileNavBtn flex flex-col items-center justify-center gap-1 text-blue-500 flex-1 h-full"
            data-target="mobileCol2">
            <i class="fa-solid fa-house text-xl"></i>
            <span class="text-xs font-bold">Feed</span>
        </button>

        <button type="button"
            class="mobileNavBtn flex flex-col items-center justify-center gap-1 text-gray-500 flex-1 h-full"
            data-target="mobileCol1">
            <i class="fa-solid fa-square-plus text-xl"></i>
            <span class="text-xs font-bold">Create</span>
        </button>

        <button type="button"
            class="mobileNavBtn flex flex-col items-center justify-center gap-1 text-gray-500 flex-1 h-full"
            data-target="mobileCol3">
            <i class="fa-solid fa-users text-xl"></i>
            <span class="text-xs font-bold">People</span>
        </button>

    </div>

    <!-- TOAST -->
    <div id="globalToast" style="display:none;"
        class="fixed bottom-24 lg:bottom-6 left-1/2 -translate-x-1/2 z-[9999] bg-gray-900 text-white text-sm font-semibold px-5 py-3 rounded-full shadow-lg flex items-center gap-2 whitespace-nowrap">
        <i class="fa-solid fa-circle-check text-green-400"></i>
        <span id="globalToastText">Done!</span>
    </div>

    <!-- FULL SCRIPT -->
    <script>
        $(document).ready(function () {
            let previewObjectUrl = null;

            function clearImagePreview() {
                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                    previewObjectUrl = null;
                }

                $('#image').val('');
                $('#imagePreview').attr('src', '');
                $('#previewBox').addClass('hidden');
            }

            window.showToast = function (message) {
                $('#globalToastText').text(message);

                $('#globalToast')
                    .stop(true, true)
                    .css('opacity', 0)
                    .css('display', 'flex')
                    .animate({ opacity: 1 }, 200)
                    .delay(1800)
                    .animate({ opacity: 0 }, 400, function () {
                        $(this).css('display', 'none');
                    });
            };

            const youtubeRegex = /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;

            window.renderYoutubeEmbeds = function (scope) {
                $(scope).find('.postCaption').each(function () {
                    let $caption = $(this);

                    if ($caption.data('ytProcessed')) {
                        return;
                    }

                    $caption.data('ytProcessed', true);

                    let match = $caption.text().match(youtubeRegex);

                    if (!match) {
                        return;
                    }

                    let videoId = match[1];
                    let $captionWrap = $caption.closest('.px-4.pb-3');

                    if ($captionWrap.length === 0) {
                        $captionWrap = $caption.parent();
                    }

                    if ($captionWrap.next('.youtubeEmbed').length > 0) {
                        return;
                    }

                    let $embed = $(
                        '<div class="youtubeEmbed w-full aspect-video bg-black">' +
                            '<iframe class="w-full h-full" src="https://www.youtube.com/embed/' + videoId + '" ' +
                                'title="YouTube video player" frameborder="0" ' +
                                'allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" ' +
                                'allowfullscreen>' +
                            '</iframe>' +
                        '</div>'
                    );

                    $captionWrap.after($embed);
                });
            };

            const mobileCols = ['mobileCol1', 'mobileCol2', 'mobileCol3'];

            window.showMobileCol = function (targetId) {
                mobileCols.forEach(function (id) {
                    if (id === targetId) {
                        $('#' + id).removeClass('hidden');
                    } else {
                        $('#' + id).addClass('hidden');
                    }
                });

                $('.mobileNavBtn')
                    .removeClass('text-blue-500')
                    .addClass('text-gray-500');

                $('.mobileNavBtn[data-target="' + targetId + '"]')
                    .removeClass('text-gray-500')
                    .addClass('text-blue-500');
            };

            $('#image').on('change', function () {
                let file = this.files[0];

                if (!file) {
                    clearImagePreview();
                    return;
                }

                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                }

                previewObjectUrl = URL.createObjectURL(file);

                $('#imagePreview').attr('src', previewObjectUrl);
                $('#previewBox').removeClass('hidden');
            });

            $('#removePreview').on('click', function () {
                clearImagePreview();
            });

            $(document).on('click', '.edit-post-btn', function (e) {
                e.preventDefault();
                e.stopPropagation();

                let button = $(this);

                let postId = button.data('post-id');
                let caption = button.attr('data-caption') || '';
                let imageUrl = button.data('image') || '';
                let updateUrl = button.data('update-url');

                $('#captions').val(caption);
                $('#editPostId').val(postId);
                $('#updateUrl').val(updateUrl);

                $('#postSubmitBtn').text('Update');
                $('#cancelEditBtn').removeClass('hidden');

                $('#texterror')
                    .html('')
                    .removeClass('text-red-500 text-green-500 font-bold');

                if (imageUrl) {
                    $('#imagePreview').attr('src', imageUrl);
                    $('#previewBox').removeClass('hidden');
                } else {
                    $('#imagePreview').attr('src', '');
                    $('#previewBox').addClass('hidden');
                }

                $('#image').val('');

                $('.post-menu').addClass('hidden');

                if (window.matchMedia('(max-width: 1023px)').matches) {
                    showMobileCol('mobileCol1');
                }

                $('#mobileCol1').animate({
                    scrollTop: 0
                }, 300);

                return false;
            });

            $(document).on('click', '#cancelEditBtn', function () {
                $('#postid')[0].reset();

                $('#editPostId').val('');
                $('#updateUrl').val('');

                $('#postSubmitBtn').text('Post');
                $('#cancelEditBtn').addClass('hidden');

                clearImagePreview();

                $('#texterror')
                    .html('')
                    .removeClass('text-red-500 text-green-500 font-bold');
            });

            $('#postid').on('submit', function (e) {
                e.preventDefault();
                e.stopImmediatePropagation();

                let formData = new FormData(this);

                let editPostId = $('#editPostId').val();
                let updateUrl = $('#updateUrl').val();

                let ajaxUrl = "{{ route('posts.store') }}";

                if (editPostId) {
    ajaxUrl = updateUrl;

    if (formData.has('_method')) {
        formData.set('_method', 'PUT');
    } else {
        formData.append('_method', 'PUT');
    }
}

                $('#texterror')
                    .html('')
                    .removeClass('text-red-500 text-green-500 font-bold');

                $.ajax({
                    url: ajaxUrl,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function (response) {
                        if (editPostId) {
                            $('#postCaption-' + editPostId)
                                .text(response.captions || '')
                                .removeData('ytProcessed');

                            let captionWrap = $('#postCaption-' + editPostId).closest('.px-4.pb-3');

                            if (captionWrap.length === 0) {
                                captionWrap = $('#postCaption-' + editPostId).parent();
                            }

                            captionWrap.next('.youtubeEmbed').remove();

                            if (response.image_url) {
                                if ($('#postImage-' + editPostId).length) {
                                    $('#postImage-' + editPostId).attr('src', response.image_url);
                                } else {
                                    $('#postCard-' + editPostId).find('.grid.grid-cols-3').before(
                                        '<div class="postImageBox w-full h-[500px] overflow-hidden bg-gray-200">' +
                                            '<img id="postImage-' + editPostId + '" src="' + response.image_url + '" alt="Post Image" class="w-full h-full object-cover">' +
                                        '</div>'
                                    );
                                }
                            }

                            renderYoutubeEmbeds('#postCard-' + editPostId);

                            $('#postid')[0].reset();

                            $('#editPostId').val('');
                            $('#updateUrl').val('');

                            $('#postSubmitBtn').text('Post');
                            $('#cancelEditBtn').addClass('hidden');

                            clearImagePreview();

                            $('#texterror')
                                .html(response.message)
                                .addClass('text-green-500 font-bold');

                            showToast(response.message || 'Post updated successfully!');

                            return;
                        }

                        $('#noPosts').remove();

                        $('#postsList').prepend(response.post_html);
                        $('#commentsWindowsArea').append(response.comments_window_html);

                        $('#postsList img')
                            .off('load.reflow')
                            .one('load.reflow', function () {
                                $(window).trigger('resize');
                            });

                        renderYoutubeEmbeds('#postsList');

                        $('#postid')[0].reset();
                        clearImagePreview();

                        $('#texterror')
                            .html(response.message)
                            .addClass('text-green-500 font-bold');

                        showToast(response.message || 'Post created successfully!');
                    },

                    error: function (xhr) {
                        console.log(xhr.responseText);

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let firstError = Object.values(errors)[0][0];

                            $('#texterror')
                                .html(firstError)
                                .addClass('text-red-500 font-bold');
                        } else if (xhr.status === 403) {
                            alert('Unauthorized action');
                        } else {
                            alert('Post save failed');
                        }
                    }
                });

                return false;
            });

            $(document).on('submit', '.delete-post-form', function (e) {
                e.preventDefault();
                e.stopPropagation();

                let form = $(this);
                let deleteUrl = form.attr('action');
                let postId = form.data('post-id');

                if (!confirm('Are you sure you want to delete this post?')) {
                    return;
                }

                $.ajax({
                    url: deleteUrl,
                    type: "POST",
                    data: form.serialize(),

                    success: function (response) {
                        $('.post-menu').addClass('hidden');

                        $('#postCard-' + postId).remove();
                        $('#commentsWindow-' + postId).remove();

                        showToast(response.message || 'Post deleted successfully!');
                    },

                    error: function (xhr) {
                        console.log(xhr.responseText);

                        if (xhr.status === 403) {
                            alert('You are not allowed to delete this post');
                        } else if (xhr.status === 404) {
                            alert('Post not found');
                        } else {
                            alert('Post deletion failed');
                        }
                    }
                });
            });

            $(document).on('click', '.postLikeBtn', function () {
                let button = $(this);
                let postId = button.data('post-id');

                $.ajax({
                    url: '/posts/' + postId + '/like',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },

                    success: function (response) {
                        $('#postLikeCount-' + postId).text(response.like_count);

                        if (response.liked) {
                            button.removeClass('text-gray-600').addClass('text-blue-500');
                            button.find('i').removeClass('fa-regular').addClass('fa-solid');
                            button.find('span').text('Liked');
                        } else {
                            button.removeClass('text-blue-500').addClass('text-gray-600');
                            button.find('i').removeClass('fa-solid').addClass('fa-regular');
                            button.find('span').text('Like');
                        }
                    },

                    error: function (xhr) {
                        console.log(xhr.responseText);
                        alert('Like failed');
                    }
                });
            });

            $(document).on('click', '.openCommentsBtn', function () {
                let postId = $(this).data('post-id');

                $('#column3Default').addClass('hidden');
                $('.commentsWindow').addClass('hidden');
                $('#commentsWindow-' + postId).removeClass('hidden');

                if (window.matchMedia('(max-width: 1023px)').matches) {
                    showMobileCol('mobileCol3');
                }
            });

            $(document).on('click', '.backToColumn3', function () {
                $('.commentsWindow').addClass('hidden');
                $('#column3Default').removeClass('hidden');

                if (window.matchMedia('(max-width: 1023px)').matches) {
                    showMobileCol('mobileCol2');
                }
            });

            $(document).on('submit', '.commentForm', function (e) {
                e.preventDefault();

                let form = $(this);
                let postId = form.data('post-id');
                let commentText = form.find('textarea[name="comments"]').val();

                form.find('.commentError')
                    .addClass('hidden')
                    .text('');

                $.ajax({
                    url: '/posts/' + postId + '/comment',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        comments: commentText
                    },

                    success: function (response) {
                        $('#noComments-' + postId).remove();

                        $('#commentsList-' + postId).prepend(response.comment_html);

                        $('#postCommentCount-' + postId).text(response.comment_count);

                        form.find('textarea[name="comments"]').val('');
                    },

                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let firstError = Object.values(errors)[0][0];

                            form.find('.commentError')
                                .removeClass('hidden')
                                .text(firstError);
                        } else {
                            console.log(xhr.responseText);
                            alert('Comment failed');
                        }
                    }
                });
            });

            $(document).on('click', '.commentLikeBtn', function () {
                let button = $(this);
                let commentId = button.data('comment-id');

                $.ajax({
                    url: '/comments/' + commentId + '/like',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },

                    success: function (response) {
                        $('#commentLikeCount-' + commentId).text(response.like_count);

                        if (response.liked) {
                            button.removeClass('text-gray-500').addClass('text-blue-500');
                        } else {
                            button.removeClass('text-blue-500').addClass('text-gray-500');
                        }
                    },

                    error: function (xhr) {
                        console.log(xhr.responseText);
                        alert('Comment like failed');
                    }
                });
            });

            $(document).on('click', '.shareBtn', function () {
                let button = $(this);
                let postId = button.data('post-id');
                let fallbackLink = button.data('share-link');

                $.ajax({
                    url: '/posts/' + postId + '/share',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },

                    success: function (response) {
                        let linkToCopy = response.share_link || fallbackLink;

                        if (navigator.clipboard && linkToCopy) {
                            navigator.clipboard.writeText(linkToCopy);
                        }

                        $('#shareCount-' + postId).text(response.share_count);

                        showToast(response.message || 'Link copied to clipboard!');
                    },

                    error: function (xhr) {
                        console.log(xhr.responseText);
                        alert('Share failed');
                    }
                });
            });

            $(document).on('click', '.post-menu-btn', function (e) {
                e.stopPropagation();

                let currentMenu = $(this).siblings('.post-menu');

                $('.post-menu').not(currentMenu).addClass('hidden');

                currentMenu.toggleClass('hidden');
            });

            $(document).on('click', '.post-menu', function (e) {
                e.stopPropagation();
            });

            $(document).on('click', function () {
                $('.post-menu').addClass('hidden');
            });

            $(document).on('click', '.mobileNavBtn', function () {
                showMobileCol($(this).data('target'));
            });

            $('.postViewCard').each(function () {
                let postId = $(this).data('post-id');

                $.ajax({
                    url: "{{ route('post.view.store') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        post_id: postId
                    },

                    success: function (response) {
                        console.log('View stored:', response);
                    },

                    error: function (xhr) {
                        console.log('View store error:', xhr.status);
                        console.log(xhr.responseText);
                    }
                });
            });

            renderYoutubeEmbeds('#postsList');
        });
    </script>

</body>