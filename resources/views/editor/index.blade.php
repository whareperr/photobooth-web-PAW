
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Photobooth - Photo Preview</title>
</head>
<body>

    <main class="editor-container">

        <!-- Bagian Preview Foto -->
        <section class="preview-section">

            <h1>preview</h1>

            <div class="preview-card">

                <div class="preview-header">
                    <p>See Your Photo</p>
                </div>

                <div class="photo-preview">// ini jangan lupa ubah sama foto dari kamera
                    <img
                        id="captured-photo"
                        class="captured-photo"
                        src="https://i.pinimg.com/736x/8f/65/91/8f6591c3ef673d66db6037418f0f273b.jpg"
                        alt="Captured Photo"
                    >
                </div>

            </div>

            <button
                type="button"
                class="retake-button"
                onclick="window.location.href='/camera'">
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

                <textarea
                    id="photo-note"
                    maxlength="50"
                    placeholder="Write here..."
                ></textarea>

                <p class="character-counter">
                    0/50 character
                </p>

            </div>

            <button
                type="button"
                class="finish-button"
                onclick="window.location.href='/final-photo'">
                Finish
            </button>

        </section>

    </main>

</body>
</html>
