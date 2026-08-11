@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="mb-4">
                <h2 class="fw-bold mb-1">
                    Edit Post
                </h2>

                <p class="text-muted">
                    Update your post.
                </p>
            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form method="POST"
                          action="{{ route('posts.update', $post) }}">

                        @csrf
                        @method('PUT')

                        <div class="d-flex align-items-center mb-4">

                            <div
                                class="rounded-circle bg-primary text-white
                                       d-flex align-items-center
                                       justify-content-center me-3"
                                style="width:50px;height:50px;">

                                {{ strtoupper(substr($post->user->name, 0, 1)) }}

                            </div>

                            <div>

                                <h6 class="fw-bold mb-0">
                                    {{ $post->user->name }}
                                </h6>

                                <small class="text-muted">
                                    Edit your post
                                </small>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label for="content"
                                   class="form-label fw-semibold">

                                Post Content

                            </label>

                            <textarea
                                name="content"
                                id="content"
                                rows="6"
                                class="form-control"
                                required>{{ old('content', $post->content) }}</textarea>

                        </div>

                        <div class="mb-4">

                            <label for="privacy"
                                   class="form-label fw-semibold">

                                Privacy

                            </label>

                            <select name="privacy"
                                    id="privacy"
                                    class="form-select">

                                <option value="public"
                                    {{ old('privacy', $post->privacy) === 'public' ? 'selected' : '' }}>
                                    Public
                                </option>

                                <option value="friends"
                                    {{ old('privacy', $post->privacy) === 'friends' ? 'selected' : '' }}>
                                    Friends
                                </option>

                                <option value="only_me"
                                    {{ old('privacy', $post->privacy) === 'only_me' ? 'selected' : '' }}>
                                    Only Me
                                </option>

                            </select>

                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary px-4">

                                Update Post

                            </button>

                            <a href="{{ route('dashboard') }}"
                               class="btn btn-outline-secondary">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection