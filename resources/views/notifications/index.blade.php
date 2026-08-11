@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">
                Notifications 🔔
            </h2>

            <p class="text-muted mb-0">
                Stay updated with your activity.
            </p>
        </div>

        @if(auth()->user()->unreadNotifications->count() > 0)

            <form action="{{ route('notifications.read-all') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-outline-primary btn-sm">

                    Mark all as read

                </button>

            </form>

        @endif

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            @forelse($notifications as $notification)

                <div class="p-4 border-bottom
                    {{ $notification->read_at ? '' : 'bg-light' }}">

                    <div class="d-flex align-items-start">

                        <div class="rounded-circle bg-primary text-white
                                    d-flex align-items-center
                                    justify-content-center me-3"
                             style="width:45px;height:45px;">

                            🔔

                        </div>

                        <div class="flex-grow-1">

                            <p class="mb-1 fw-semibold">

                                {{ $notification->data['message'] ?? 'You have a new notification.' }}

                            </p>

                            <small class="text-muted">

                                {{ $notification->created_at->diffForHumans() }}

                            </small>

                        </div>


                        @if(!$notification->read_at)

                            <form action="{{ route('notifications.read', $notification->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-sm btn-outline-secondary">

                                    Mark read

                                </button>

                            </form>

                        @else

                            <span class="badge text-bg-secondary">
                                Read
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="text-center py-5">

                    <div style="font-size:45px;">
                        🔔
                    </div>

                    <h5 class="fw-bold mt-3">
                        No notifications
                    </h5>

                    <p class="text-muted mb-0">
                        You're all caught up!
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection