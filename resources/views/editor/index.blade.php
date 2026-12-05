<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Photobooth - Photo Preview</title>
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


    <main class="editor-container">

        <!-- Bagian Preview Foto -->
        <section class="preview-section">

            <h1>preview</h1>

            <div class="preview-card">

                <div class="preview-header">
                    <p>See Your Photo</p>
                </div>

                <div class="photo-preview">
                    <div class="strip-preview">
                        <img class="strip-photo"
                            src="https://i.pinimg.com/736x/8f/65/91/8f6591c3ef673d66db6037418f0f273b.jpg" alt="">
                        <img class="strip-photo"
                            src="https://i.pinimg.com/736x/8f/65/91/8f6591c3ef673d66db6037418f0f273b.jpg" alt="">
                        <img class="strip-photo"
                            src="https://i.pinimg.com/736x/8f/65/91/8f6591c3ef673d66db6037418f0f273b.jpg" alt="">
                        <img class="strip-frame" id="strip-frame" src="{{ asset('images/frames/chocolate.png') }}"
                            alt="Frame">
                    </div>
                </div>

            </div>

            <button type="button" class="retake-button" onclick="window.location.href='{{ url('/booth') }}'">
                Retake
            </button>

        </section>


        <!-- Bagian Note -->
        <section class="note-section">

            <div class="note-heading">
                <h2>Wanna add a note?</h2>
                <p>Special to someone</p>
            </div>

            <div class="note-input-container">

                <textarea id="photo-note" maxlength="50" placeholder="Write here..."></textarea>

                <p class="character-counter">
                    0/50 character
                </p>

            </div>

            <button type="button" class="finish-button" onclick="window.location.href='/final-photo'">
                Finish
            </button>

        </section>

    </main>

</body>

</html>