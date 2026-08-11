@extends('layouts.app')

@section('title', 'Create Post')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="mb-4">
                <h2 class="fw-bold mb-1">
                    Create Post
                </h2>

                <p class="text-muted">
                    Share something with your friends.
                </p>
            </div>


            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    {{-- Validation Errors --}}
                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    @endif


                    {{-- Create Post Form --}}
                    <form method="POST"
                          action="{{ route('posts.store') }}"
                          enctype="multipart/form-data">

                        @csrf


                        {{-- User --}}
                        <div class="d-flex align-items-center mb-4">

                            <div
                                class="rounded-circle bg-primary text-white
                                       d-flex align-items-center
                                       justify-content-center me-3"
                                style="width:50px;height:50px;">

                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                            </div>

                            <div>

                                <h6 class="mb-0 fw-bold">
                                    {{ Auth::user()->name }}
                                </h6>

                                <small class="text-muted">
                                    Create a new post
                                </small>

                            </div>

                        </div>


                        {{-- Content --}}
                        <div class="mb-3">

                            <label for="content"
                                   class="form-label fw-semibold">

                                What's on your mind?

                            </label>

                            <textarea
                                name="content"
                                id="content"
                                rows="6"
                                class="form-control"
                                placeholder="Write something..."
                                required>{{ old('content') }}</textarea>

                        </div>


                        {{-- Image --}}
                        <div class="mb-3">

                            <label for="image"
                                   class="form-label fw-semibold">

                                Image

                            </label>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                class="form-control"
                                accept="image/*">

                            <small class="text-muted">
                                JPG, JPEG, PNG, GIF or WEBP — Max 5MB
                            </small>

                        </div>


                        {{-- Video --}}
                        <div class="mb-3">

                            <label for="video"
                                   class="form-label fw-semibold">

                                Video

                            </label>

                            <input
                                type="file"
                                name="video"
                                id="video"
                                class="form-control"
                                accept="video/*">

                            <small class="text-muted">
                                MP4, MOV, AVI or WEBM — Max 50MB
                            </small>

                        </div>


                        {{-- Privacy --}}
                        <div class="mb-4">

                            <label for="privacy"
                                   class="form-label fw-semibold">

                                Privacy

                            </label>

                            <select name="privacy"
                                    id="privacy"
                                    class="form-select">

                                <option value="public"
                                    {{ old('privacy') === 'public' ? 'selected' : '' }}>
                                    Public
                                </option>

                                <option value="friends"
                                    {{ old('privacy') === 'friends' ? 'selected' : '' }}>
                                    Friends
                                </option>

                                <option value="only_me"
                                    {{ old('privacy') === 'only_me' ? 'selected' : '' }}>
                                    Only Me
                                </option>

                            </select>

                        </div>


                        {{-- Buttons --}}
                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary px-4">

                                Publish Post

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