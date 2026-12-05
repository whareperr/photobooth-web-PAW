<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Photobooth - Final Photo</title>
</head>

<body>
    <div class="lp">
        <header class="lp-nav">
            <a class="lp-logo" href="{{ url('/') }}" aria-label="Postal Club home">
                <img class="lp-logo-stamp" src="{{ asset('images/postal/stamp.png') }}" alt="Postal Club">
                <span class="lp-logo-word">Postal Club</span>
            </a>

            <nav class="lp-menu" aria-label="Primary navigation">
                <a href="{{ url('/') }}">The Booth</a>

                @auth
                    <details class="lp-account">
                        <summary>
                            My Account <span class="lp-account-arrow">⌄</span>
                        </summary>

                        <div class="lp-account-dropdown">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Log out</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="lp-nav-login">Log in</a>
                @endauth
            </nav>
        </header>
    </div>
    <main class="final-container">

        <a href="{{ url('/dashboard') }}" class="final-back">
            <svg class="back-icon" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="17" fill="#D6D0C5" stroke="#171717" stroke-width="2.5" />

                <path d="M22 11 L13 20 L22 29 M13 20 H29" fill="none" stroke="#171717" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>

            <span>take photo again</span>
        </a>

        <section class="final-content">

            <div class="final-header">
                <h1>Here's Your Photo</h1>
            </div>

            <div class="final-preview">

               
                <div class="photo-layer">
                    <div class="strip-preview">
                        <img class="strip-photo" alt="Captured photo 1">
                        <img class="strip-photo" alt="Captured photo 2">
                        <img class="strip-photo" alt="Captured photo 3">

                        <img class="strip-frame" alt="Selected photo frame">
                    </div>
                </div>


                <div class="postcard-layer">
                    <div class="final-postcard">
                        <div class="final-postcard__art" aria-hidden="true">
                            @include('final-photo.partials.postcard-art')
                        </div>

                        <div id="final-note" role="region" aria-label="Postcard note" tabindex="0"></div>
                    </div>
                </div>

            </div>

            <button type="button" class="download-button">
                Download
            </button>

        </section>

    </main>

</body>

</html>