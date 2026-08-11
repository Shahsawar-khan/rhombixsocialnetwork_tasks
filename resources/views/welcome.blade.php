<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Rhombix Social Network</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <div class="welcome-page">

        {{-- Navbar --}}
        <nav class="welcome-navbar">

            <div class="welcome-container">

                <a href="{{ url('/') }}"
                   class="welcome-logo">

                    Rhombix
                    <span>Social</span>

                </a>

                <div class="welcome-nav-buttons">

                    @auth

                        <a href="{{ route('dashboard') }}"
                           class="welcome-btn welcome-btn-outline">

                            Dashboard

                        </a>

                    @else

                        <a href="{{ route('login') }}"
                           class="welcome-btn welcome-btn-outline">

                            Log in

                        </a>

                        <a href="{{ route('register') }}"
                           class="welcome-btn welcome-btn-primary">

                            Register

                        </a>

                    @endauth

                </div>

            </div>

        </nav>


        {{-- Hero Section --}}
        <main class="welcome-hero">

            <div class="welcome-container">

                <div class="welcome-grid">


                    {{-- Left Content --}}
                    <div class="welcome-content">

                        <div class="welcome-badge">

                            ✨ Connect • Share • Discover

                        </div>


                        <h1>

                            Connect with people.
                            <span>Share your world.</span>

                        </h1>


                        <p>

                            Welcome to Rhombix Social Network —
                            a simple and modern place to connect
                            with friends, share posts, and stay
                            connected in real time.

                        </p>


                        <div class="welcome-actions">

                            @auth

                                <a href="{{ route('dashboard') }}"
                                   class="welcome-main-btn">

                                    Go to Dashboard
                                    <span>→</span>

                                </a>

                            @else

                                <a href="{{ route('register') }}"
                                   class="welcome-main-btn">

                                    Get Started
                                    <span>→</span>

                                </a>

                                <a href="{{ route('login') }}"
                                   class="welcome-secondary-btn">

                                    Already have an account?

                                </a>

                            @endauth

                        </div>


                        {{-- Features --}}
                        <div class="welcome-features">

                            <div class="welcome-feature">

                                <div class="feature-icon">
                                    👥
                                </div>

                                <div>
                                    <strong>
                                        Connect
                                    </strong>

                                    <small>
                                        Find friends
                                    </small>
                                </div>

                            </div>


                            <div class="welcome-feature">

                                <div class="feature-icon">
                                    💬
                                </div>

                                <div>
                                    <strong>
                                        Share
                                    </strong>

                                    <small>
                                        Post & comment
                                    </small>
                                </div>

                            </div>


                            <div class="welcome-feature">

                                <div class="feature-icon">
                                    🔔
                                </div>

                                <div>
                                    <strong>
                                        Real-time
                                    </strong>

                                    <small>
                                        Stay updated
                                    </small>
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Right Visual --}}
                    <div class="welcome-visual">

                        <div class="social-card card-main">

                            <div class="social-card-header">

                                <div class="avatar avatar-blue">
                                    S
                                </div>

                                <div>

                                    <strong>
                                        Shahsawar Khan
                                    </strong>

                                    <small>
                                        Just now
                                    </small>

                                </div>

                                <span class="dots">
                                    •••
                                </span>

                            </div>


                            <p class="social-post-text">

                                Building something amazing
                                with Rhombix Social 🚀

                            </p>


                            <div class="social-post-image">

                                <span>
                                    ✨
                                </span>

                                <strong>
                                    Connect. Share. Discover.
                                </strong>

                            </div>


                            <div class="social-actions">

                                <span>
                                    ❤️ 24
                                </span>

                                <span>
                                    💬 8
                                </span>

                                <span>
                                    ↗ Share
                                </span>

                            </div>

                        </div>


                        {{-- Floating notification --}}
                        <div class="floating-card notification-card">

                            <div class="notification-icon">
                                ❤️
                            </div>

                            <div>

                                <strong>
                                    New Like
                                </strong>

                                <p>
                                    Yaseen liked your post
                                </p>

                            </div>

                        </div>


                        {{-- Floating friend card --}}
                        <div class="floating-card friend-card">

                            <div class="avatar avatar-purple">
                                Y
                            </div>

                            <div>

                                <strong>
                                    Yaseen Khan
                                </strong>

                                <p>
                                    New friend request
                                </p>

                            </div>

                            <span class="online-dot"></span>

                        </div>

                    </div>

                </div>

            </div>

        </main>


        {{-- Footer --}}
        <footer class="welcome-footer">

            <div class="welcome-container">

                <span>
                    © {{ date('Y') }} Rhombix Social Network
                </span>

                <span>
                    Built with ❤️
                </span>

            </div>

        </footer>

    </div>

</body>

</html>