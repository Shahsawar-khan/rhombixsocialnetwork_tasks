@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            {{-- Success Message --}}
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


            {{-- Validation Errors --}}
            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Profile Card --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4 p-md-5">


                    {{-- Profile Header --}}
                    <div class="text-center mb-4">

                        {{-- Profile Avatar --}}
                        <div class="mx-auto mb-3 rounded-circle bg-primary text-white
                                    d-flex align-items-center justify-content-center"
                             style="width:100px;height:100px;font-size:40px;">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>


                        <h2 class="fw-bold mb-1">

                            {{ $user->name }}

                        </h2>


                        <p class="text-muted mb-0">

                            {{ $user->email }}

                        </p>

                    </div>


                    <hr>


                    {{-- Profile Information --}}
                    <div class="row g-4 mt-2">


                        {{-- Name --}}
                        <div class="col-md-6">

                            <div class="p-3 bg-light rounded">

                                <small class="text-muted d-block">

                                    Name

                                </small>

                                <strong>

                                    {{ $user->name }}

                                </strong>

                            </div>

                        </div>


                        {{-- Email --}}
                        <div class="col-md-6">

                            <div class="p-3 bg-light rounded">

                                <small class="text-muted d-block">

                                    Email

                                </small>

                                <strong>

                                    {{ $user->email }}

                                </strong>

                            </div>

                        </div>


                        {{-- Member Since --}}
                        <div class="col-md-6">

                            <div class="p-3 bg-light rounded">

                                <small class="text-muted d-block">

                                    Member Since

                                </small>

                                <strong>

                                    {{ $user->created_at->format('M d, Y') }}

                                </strong>

                            </div>

                        </div>


                        {{-- Current Privacy --}}
                        <div class="col-md-6">

                            <div class="p-3 bg-light rounded">

                                <small class="text-muted d-block">

                                    Profile Privacy

                                </small>

                                <strong>

                                    @if($user->privacy === 'public')

                                        🌎 Public

                                    @elseif($user->privacy === 'friends')

                                        👥 Friends

                                    @else

                                        🔒 Only Me

                                    @endif

                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- Edit Profile --}}
                    <div class="text-center mt-4">

                        <a href="{{ route('profile.edit') }}"
                           class="btn btn-primary px-4">

                            Edit Profile

                        </a>

                    </div>

                </div>

            </div>


            {{-- Privacy Settings Card --}}
            <div class="card border-0 shadow-sm">

                <div class="card-body p-4 p-md-5">

                    <div class="mb-4">

                        <h4 class="fw-bold mb-1">

                            🔐 Privacy Settings

                        </h4>

                        <p class="text-muted mb-0">

                            Choose who can see your profile.

                        </p>

                    </div>


                    <form method="POST"
                          action="{{ route('profile.privacy.update') }}">

                        @csrf

                        @method('PUT')


                        {{-- Public --}}
                        <div class="form-check border rounded p-3 mb-3">

                            <input class="form-check-input ms-0 me-2"
                                   type="radio"
                                   name="privacy"
                                   id="privacy_public"
                                   value="public"
                                   {{ $user->privacy === 'public' ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="privacy_public">

                                <strong>
                                    🌎 Public
                                </strong>

                                <small class="d-block text-muted ms-4">

                                    Everyone can see your profile.

                                </small>

                            </label>

                        </div>


                        {{-- Friends --}}
                        <div class="form-check border rounded p-3 mb-3">

                            <input class="form-check-input ms-0 me-2"
                                   type="radio"
                                   name="privacy"
                                   id="privacy_friends"
                                   value="friends"
                                   {{ $user->privacy === 'friends' ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="privacy_friends">

                                <strong>
                                    👥 Friends
                                </strong>

                                <small class="d-block text-muted ms-4">

                                    Only your friends can see your profile.

                                </small>

                            </label>

                        </div>


                        {{-- Only Me --}}
                        <div class="form-check border rounded p-3 mb-4">

                            <input class="form-check-input ms-0 me-2"
                                   type="radio"
                                   name="privacy"
                                   id="privacy_only_me"
                                   value="only_me"
                                   {{ $user->privacy === 'only_me' ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="privacy_only_me">

                                <strong>
                                    🔒 Only Me
                                </strong>

                                <small class="d-block text-muted ms-4">

                                    Only you can see your profile.

                                </small>

                            </label>

                        </div>


                        {{-- Save Button --}}
                        <button type="submit"
                                class="btn btn-primary px-4">

                            Save Privacy Settings

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection