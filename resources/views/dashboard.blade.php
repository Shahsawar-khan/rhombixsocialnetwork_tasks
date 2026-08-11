@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container py-5">

    {{-- Success Message --}}
    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- Dashboard Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Home
            </h2>

            <p class="text-muted mb-0">
                Welcome back, {{ Auth::user()->name }}
            </p>

        </div>


        <a href="{{ route('posts.create') }}"
           class="btn btn-primary">

            + Create Post

        </a>

    </div>


    {{-- Social Feed --}}
    <div class="row justify-content-center">

        <div class="col-lg-8">

            @forelse($posts as $post)

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">


                        {{-- Post User --}}
                        <div class="d-flex align-items-center mb-3">


                            {{-- Profile Circle --}}
                            <div
                                class="rounded-circle bg-primary text-white
                                       d-flex align-items-center
                                       justify-content-center me-3"
                                style="width:50px;height:50px;">

                                {{ strtoupper(substr($post->user->name, 0, 1)) }}

                            </div>


                            {{-- User Information --}}
                            <div>

                                <h6 class="fw-bold mb-0">
                                    {{ $post->user->name }}
                                </h6>

                                <small class="text-muted">

                                    {{ $post->created_at->diffForHumans() }}

                                    ·

                                    {{ ucfirst(str_replace('_', ' ', $post->privacy)) }}

                                </small>

                            </div>


                            {{-- Edit / Delete --}}
                            @if ($post->user_id === Auth::id())

                                <div class="dropdown ms-auto">

                                    <button class="btn btn-sm btn-light"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">

                                        ⋮

                                    </button>


                                    <ul class="dropdown-menu dropdown-menu-end">


                                        {{-- Edit --}}
                                        <li>

                                            <a class="dropdown-item"
                                               href="{{ route('posts.edit', $post) }}">

                                                ✏️ Edit Post

                                            </a>

                                        </li>


                                        {{-- Delete --}}
                                        <li>

                                            <form
                                                action="{{ route('posts.destroy', $post) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this post?');">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit"
                                                        class="dropdown-item text-danger">

                                                    🗑️ Delete Post

                                                </button>

                                            </form>

                                        </li>

                                    </ul>

                                </div>

                            @endif

                        </div>


                        {{-- Post Content --}}
                        @if ($post->content)

                            <div class="mb-3">

                                <p class="mb-0"
                                   style="white-space: pre-line;">

                                    {{ $post->content }}

                                </p>

                            </div>

                        @endif


                        {{-- Post Image --}}
                        @if ($post->image)

                            <div class="mb-3">

                                <img
                                    src="{{ asset('storage/' . $post->image) }}"
                                    alt="Post image"
                                    class="img-fluid rounded"
                                    style="max-height:500px;
                                           width:100%;
                                           object-fit:cover;">

                            </div>

                        @endif


                        {{-- Post Video --}}
                        @if ($post->video)

                            <div class="mb-3">

                                <video
                                    controls
                                    class="w-100 rounded"
                                    style="max-height:500px;">

                                    <source
                                        src="{{ asset('storage/' . $post->video) }}"
                                        type="video/mp4">

                                    Your browser does not support video playback.

                                </video>

                            </div>

                        @endif
{{-- Comments Section --}}
<div class="border-top pt-3 mt-3">

    {{-- Comment Form --}}
    <form action="{{ route('comments.store', $post) }}"
          method="POST"
          class="mb-3">

        @csrf

        <div class="input-group">

            <input type="text"
       name="content"
       id="comment-{{ $post->id }}"
       class="form-control"
       placeholder="Write a comment..."
       maxlength="1000"
       required>

            <button type="submit"
                    class="btn btn-primary">

                Comment

            </button>

        </div>

    </form>


    {{-- Comments List --}}
    @forelse($post->comments->sortByDesc('created_at') as $comment)

        <div class="d-flex mb-3">

            {{-- User Avatar --}}
            <div
                class="rounded-circle bg-secondary text-white
                       d-flex align-items-center
                       justify-content-center me-2"
                style="width:38px;height:38px;min-width:38px;">

                {{ strtoupper(substr($comment->user->name, 0, 1)) }}

            </div>


            {{-- Comment --}}
            <div class="bg-light rounded px-3 py-2 flex-grow-1">

                <div class="d-flex justify-content-between">

                    <strong>
                        {{ $comment->user->name }}
                    </strong>


                    {{-- Delete Own Comment --}}
                    @if ($comment->user_id === Auth::id())

                        <form action="{{ route('comments.destroy', $comment) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this comment?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm text-danger p-0">

                                Delete

                            </button>

                        </form>

                    @endif

                </div>


                <div class="small mt-1">
                    {{ $comment->content }}
                </div>


                <small class="text-muted">
                    {{ $comment->created_at->diffForHumans() }}
                </small>

            </div>

        </div>

    @empty

        <p class="text-muted small mb-0">
            No comments yet. Be the first to comment.
        </p>

    @endforelse

</div>

                        {{-- Post Actions --}}
                        <div class="border-top pt-3">

                            <div class="d-flex gap-2">

                                <form action="{{ route('posts.like', $post) }}"
      method="POST"
      class="flex-fill">

    @csrf

    <div class="d-flex align-items-center mb-2">

    <form action="{{ route('posts.like', $post) }}"
          method="POST"
          class="me-2">

        @csrf

        <button type="submit"
                class="btn btn-light">

            ❤️ Like

        </button>

    </form>

    @if($post->likes->count() > 0)

        <button type="button"
                class="btn btn-link text-decoration-none"
                data-bs-toggle="modal"
                data-bs-target="#likesModal{{ $post->id }}">

            {{ $post->likes->count() }}
            {{ $post->likes->count() == 1 ? 'Like' : 'Likes' }}

        </button>

    @endif

</div>

{{-- Likes Modal --}}
<div class="modal fade"
     id="likesModal{{ $post->id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <div class="modal-header">

                <h5 class="modal-title fw-bold">
                    ❤️ Likes
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                @foreach($post->likes as $like)

                    <div class="d-flex align-items-center
                                mb-3">

                        <div
                            class="rounded-circle bg-primary text-white
                                   d-flex align-items-center
                                   justify-content-center me-3"
                            style="width:45px;height:45px;">

                            {{ strtoupper(substr($like->user->name, 0, 1)) }}

                        </div>

                        <div>

                            <h6 class="fw-bold mb-0">
                                {{ $like->user->name }}
                            </h6>

                            <small class="text-muted">
                                Liked this post
                            </small>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>
</form>


                                <button type="button"
        class="btn btn-light flex-fill"
        onclick="document.getElementById('comment-{{ $post->id }}').focus()">

    💬 Comment

</button>


                                <button class="btn btn-light flex-fill">

                                    ↗ Share

                                </button>

                            </div>

                        </div>


                    </div>

                </div>


            @empty

                {{-- No Posts --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-body text-center py-5">

                        <h4 class="fw-bold">
                            No posts yet
                        </h4>

                        <p class="text-muted">
                            Be the first person to share something.
                        </p>

                        <a href="{{ route('posts.create') }}"
                           class="btn btn-primary">

                            Create Your First Post

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (!window.Echo) {
            console.error('Laravel Echo is not available.');
            return;
        }

        const userChannel = window.Echo.private(
            'App.Models.User.{{ Auth::id() }}'
        );

        userChannel.notification((notification) => {

            console.log('REAL-TIME NOTIFICATION:', notification);

            if (notification.type === 'like') {

                alert('❤️ ' + notification.message);

            } else if (notification.type === 'comment') {

                alert('💬 ' + notification.message);

            } else if (notification.type === 'friend_request') {

                alert('👥 ' + notification.message);

            } else if (notification.type === 'friend_accepted') {

                alert('✅ ' + notification.message);

            } else {

                alert(notification.message);

            }

        });

    });
</script>

@endsection