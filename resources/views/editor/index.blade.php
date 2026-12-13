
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

        <section class="preview-section">
            <h1>preview</h1>

            <div class="preview-card">
                <div class="preview-header">
                    <p>See Your Photo</p>
                </div>

                <div class="photo-preview" id="postcard-preview">
                    <div class="strip-preview">
                        <img id="photo-1" class="strip-photo" alt="Photo 1">
                        <img id="photo-2" class="strip-photo" alt="Photo 2">
                        <img id="photo-3" class="strip-photo" alt="Photo 3">

                        <img
                            class="strip-frame"
                            id="strip-frame"
                            src="{{ asset('images/frames/chocolate.png') }}"
                            alt="Frame">
                    </div>
                </div>
            </div>

            <button
                type="button"
                class="retake-button"
                onclick="window.location.href='/photo'">
                Retake
            </button>
        </section>

        <section class="note-section">
            <div class="note-heading">
                <h2>Wanna add a note?</h2>
                <p>Special to someone</p>
            </div>

            <div class="note-input-container">
                <textarea id="photo-note" maxlength="50" placeholder="Write here..."></textarea>
                <p class="character-counter">0/50 character</p>
            </div>

            <button type="button" class="finish-button" onclick="window.location.href='/final-photo'">
                Finish
            </button>
        </section>

    </main>

    <script>
            const savedPhotos = sessionStorage.getItem('capturedPhotos')
        || sessionStorage.getItem('postalClubPhotos');

        const photoElements = [
            document.getElementById('photo-1'),
            document.getElementById('photo-2'),
            document.getElementById('photo-3')
        ];

        try {
            const photos = JSON.parse(savedPhotos || 'null');

            if (!Array.isArray(photos) || photos.length !== 3 || photos.some(photo => !photo)) {
                throw new Error('Data foto tidak lengkap');
            }

            photos.forEach((photo, index) => {
                photoElements[index].src = photo;
            });

        } catch (error) {
            console.error('Editor gagal membaca foto:', error);
            alert('Foto tidak ditemukan atau tidak valid.');
            window.location.href = '/photo';
        }
    </script>

</body>

</html>
