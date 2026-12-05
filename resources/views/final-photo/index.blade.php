
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Photobooth - Final Photo</title>
</head>
<body>

    <main class="final-container">

        <a href="{{ url('/dashboard') }}" class="final-back">
            <svg class="back-icon" viewBox="0 0 40 40"
                xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="17"
                    fill="#D6D0C5"
                    stroke="#171717"
                    stroke-width="2.5"/>

                <path d="M22 11 L13 20 L22 29 M13 20 H29"
                    fill="none"
                    stroke="#171717"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"/>
            </svg>

            <span>take photo again</span>
</a>

        <section class="final-content">

            <div class="final-header">
                <h1>Here's Your Photo</h1>
            </div>

            <div class="final-preview">

                <!-- jangan lupa ubah dengan foto capture -->
                <div class="photo-layer">
                    <img
                        src="https://i.pinimg.com/736x/8f/65/91/8f6591c3ef673d66db6037418f0f273b.jpg"
                        alt="Example Photo"
                        class="final-photo-image"
                    >
                </div>

                <div class="postcard-layer">
                    <div class="postcard-paper">

                        <h2>POSTCARD</h2>

                        <div class="postcard-writing">
                            <p class="postcard-note" id="final-note"></p>
                        </div>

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
