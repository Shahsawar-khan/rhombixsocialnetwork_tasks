@extends('layouts.app')

@section('title', 'Friends')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">

        <h2 class="fw-bold mb-1">
            Friends
        </h2>

        <p class="text-muted mb-0">
            Connect with people and manage your friend requests.
        </p>

    </div>


    {{-- Success Message --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- Error Message --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- Received Requests --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                Friend Requests
            </h5>


            @forelse($receivedRequests as $request)

                <div class="d-flex align-items-center
                            justify-content-between
                            border-bottom py-3">

                    <div class="d-flex align-items-center">

                        {{-- Profile Link --}}
                        <a href="{{ route('users.profile', $request->sender) }}"
                           class="text-decoration-none">

                            <div class="rounded-circle bg-primary text-white
                                        d-flex align-items-center
                                        justify-content-center me-3"
                                 style="width:45px;height:45px;">

                                {{ strtoupper(substr($request->sender->name, 0, 1)) }}

                            </div>

                        </a>


                        <div>

                            <a href="{{ route('users.profile', $request->sender) }}"
                               class="text-decoration-none text-dark">

                                <h6 class="fw-bold mb-0">

                                    {{ $request->sender->name }}

                                </h6>

                            </a>

                            <small class="text-muted">

                                Sent you a friend request

                            </small>

                        </div>

                    </div>


                    <div class="d-flex gap-2">

                        <form action="{{ route('friend-requests.accept', $request) }}"
                              method="POST">

                            @csrf

                            <button class="btn btn-primary btn-sm">

                                Accept

                            </button>

                        </form>


                        <form action="{{ route('friend-requests.reject', $request) }}"
                              method="POST">

                            @csrf

                            <button class="btn btn-outline-secondary btn-sm">

                                Reject

                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <p class="text-muted mb-0">

                    No pending friend requests.

                </p>

            @endforelse

        </div>

    </div>



    {{-- My Friends --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">

                My Friends

            </h5>


            <div class="row g-3">

                @forelse($acceptedRequests as $friendRequest)

                    @php

                        $friend = $friendRequest->sender_id === Auth::id()
                            ? $friendRequest->receiver
                            : $friendRequest->sender;

                    @endphp


                    <div class="col-md-6 col-lg-4">

                        <div class="card border h-100">

                            <div class="card-body text-center">


                                {{-- Friend Profile --}}
                                <a href="{{ route('users.profile', $friend) }}"
                                   class="text-decoration-none">


                                    <div class="rounded-circle bg-success text-white
                                                d-flex align-items-center
                                                justify-content-center mx-auto mb-3"
                                         style="width:60px;height:60px;font-size:22px;">

                                        {{ strtoupper(substr($friend->name, 0, 1)) }}

                                    </div>


                                    <h6 class="fw-bold mb-1 text-dark">

                                        {{ $friend->name }}

                                    </h6>

                                </a>


                                <p class="text-muted small mb-0">

                                    {{ $friend->email }}

                                </p>


                                <span class="badge text-bg-success mt-3">

                                    Friends

                                </span>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <p class="text-muted mb-0">

                            You don't have any friends yet.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>



    {{-- Find People --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">

                Find People

            </h5>


            <div class="row g-3">

                @foreach($users as $user)

                    <div class="col-md-6 col-lg-4">

                        <div class="card border h-100">

                            <div class="card-body text-center">


                                {{-- User Profile --}}
                                <a href="{{ route('users.profile', $user) }}"
                                   class="text-decoration-none">


                                    <div class="rounded-circle bg-primary text-white
                                                d-flex align-items-center
                                                justify-content-center mx-auto mb-3"
                                         style="width:60px;height:60px;font-size:22px;">

                                        {{ strtoupper(substr($user->name, 0, 1)) }}

                                    </div>


                                    <h6 class="fw-bold mb-1 text-dark">

                                        {{ $user->name }}

                                    </h6>

                                </a>


                                <p class="text-muted small mb-3">

                                    {{ $user->email }}

                                </p>


                                @php

                                    $requestSent = $sentRequests
                                        ->where('receiver_id', $user->id)
                                        ->first();


                                    $requestReceived = $receivedRequests
                                        ->where('sender_id', $user->id)
                                        ->first();


                                    $isFriend = $acceptedRequests->contains(
                                        function ($request) use ($user) {

                                            return $request->sender_id === $user->id
                                                || $request->receiver_id === $user->id;

                                        }
                                    );

                                @endphp


                                @if($isFriend)

                                    <button class="btn btn-success btn-sm"
                                            disabled>

                                        ✓ Friends

                                    </button>


                                @elseif($requestSent)

                                    <button class="btn btn-secondary btn-sm"
                                            disabled>

                                        Request Sent

                                    </button>


                                @elseif($requestReceived)

                                    <span class="badge text-bg-info">

                                        Request Received

                                    </span>


                                @else

                                    <form action="{{ route('friend-requests.store', $user) }}"
                                          method="POST">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">

                                            + Add Friend

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

@endsection