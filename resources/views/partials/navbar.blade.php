<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            Rhombix Social
        </a>


        {{-- Mobile Toggle --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        {{-- Navbar --}}
        <div class="collapse navbar-collapse" id="navbarNav">


            {{-- Left Menu --}}
            <ul class="navbar-nav me-auto">

                {{-- Home --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('dashboard') }}">

                        Home

                    </a>
                </li>


                {{-- Profile --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('profile.show') }}">

                        Profile

                    </a>
                </li>


                {{-- Friends --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('friends.index') }}">

                        Friends

                    </a>
                </li>


                {{-- Notifications --}}
                <li class="nav-item dropdown">

                    <a class="nav-link position-relative"
                       href="#"
                       id="notificationDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        🔔 Notifications

                        @if(auth()->user()->unreadNotifications->count() > 0)

                            <span id="notificationBadge"
                                  class="badge rounded-pill text-bg-danger">

                                {{ auth()->user()->unreadNotifications->count() }}

                            </span>

                        @endif

                    </a>


                    {{-- Notification Dropdown --}}
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                        aria-labelledby="notificationDropdown"
                        style="width: 350px; max-height: 450px; overflow-y: auto;">

                        {{-- Header --}}
                        <li>

                            <div class="d-flex justify-content-between
                                        align-items-center px-3 py-2">

                                <strong>
                                    Notifications
                                </strong>

                                <a href="{{ route('notifications.index') }}"
                                   class="small text-decoration-none">

                                    View All

                                </a>

                            </div>

                        </li>


                        <li>
                            <hr class="dropdown-divider">
                        </li>


                        {{-- Notifications --}}
                        @forelse(auth()->user()->notifications->take(5) as $notification)

                            <li>

                                <a href="{{ route('notifications.index') }}"
                                   class="dropdown-item py-3
                                   {{ $notification->read_at ? '' : 'bg-light' }}">

                                    <div class="d-flex">

                                        {{-- Icon --}}
                                        <div class="me-3">

                                            @if($notification->data['type'] === 'like')

                                                ❤️

                                            @elseif($notification->data['type'] === 'comment')

                                                💬

                                            @elseif($notification->data['type'] === 'friend_request')

                                                👥

                                            @elseif($notification->data['type'] === 'friend_accepted')

                                                ✅

                                            @else

                                                🔔

                                            @endif

                                        </div>


                                        {{-- Content --}}
                                        <div>

                                            <div class="small">

                                                {{ $notification->data['message'] }}

                                            </div>

                                            <small class="text-muted">

                                                {{ $notification->created_at->diffForHumans() }}

                                            </small>

                                        </div>

                                    </div>

                                </a>

                            </li>

                        @empty

                            <li>

                                <div class="text-center py-4">

                                    <div class="fs-3 mb-2">
                                        🔔
                                    </div>

                                    <p class="text-muted mb-0">

                                        No notifications yet.

                                    </p>

                                </div>

                            </li>

                        @endforelse


                        <li>
                            <hr class="dropdown-divider">
                        </li>


                        {{-- View All --}}
                        <li>

                            <a href="{{ route('notifications.index') }}"
                               class="dropdown-item text-center fw-semibold">

                                View All Notifications

                            </a>

                        </li>

                    </ul>

                </li>

            </ul>


            {{-- Right Menu --}}
            <ul class="navbar-nav align-items-center">

                {{-- Username --}}
                <li class="nav-item">

                    <span class="nav-link text-white">

                        {{ Auth::user()->name }}

                    </span>

                </li>


                {{-- Logout --}}
                <li class="nav-item ms-2">

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="btn btn-light btn-sm">

                            Logout

                        </button>

                    </form>

                </li>

            </ul>

        </div>

    </div>

</nav>