@extends('layouts.app')

@section('title', $user->name . "'s Profile")

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4 p-md-5">

                    {{-- Profile Header --}}
                    <div class="text-center mb-4">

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

                    </div>

                    {{-- Privacy Status --}}
                    <div class="mt-4">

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

                    {{-- Back Button --}}
                    <div class="text-center mt-4">

                        <a href="{{ route('friends.index') }}"
                           class="btn btn-outline-primary">

                            ← Back to Friends

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection