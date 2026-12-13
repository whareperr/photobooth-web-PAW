<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postal Club - Photo Booth</title>

    {{-- Fonts used by booth.css (remove if already loaded in globals/styleguide) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond&family=Dawning+of+a+New+Day&family=Inter:wght@400;500&family=Tangerine&display=swap"
        rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])    
    <link rel="stylesheet" href="{{ asset('css/booth.css') }}">
</head>

<body>

    <div class="postal-club-kamera">

        <!-- HEADER -->
        <header class="lp-nav">
            <a class="lp-logo" href="{{ url('/') }}" aria-label="Postal Club home">
                <img class="lp-logo-stamp" src="{{ asset('images/postal/stamp.png') }}" alt="Postal Club">
                <span class="lp-logo-word">Postal Club</span>
            </a>

            <nav class="lp-menu" aria-label="Primary navigation">
                <a href="{{ route('photo') }}">The Booth</a>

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
        <!-- MAIN CAMERA PAGE -->
        <main class="kamera">

            <!-- Airmail stripes (images/camera/group-35.png, group-36.png) -->
            <div class="edge edge-top" aria-hidden="true"></div>
            <div class="edge edge-bottom" aria-hidden="true"></div>

            <h1 class="wish-you-were-here">Take the moment!</h1>

            <section class="booth" aria-label="Photo booth">

                <!-- CAMERA PREVIEW -->
                <div class="frame">
                    <video id="camera" autoplay playsinline muted hidden></video>
                    <canvas id="photoCanvas" hidden></canvas>

                    <div class="camera-placeholder" id="cameraPlaceholder">
                        <h2>Your Camera Preview</h2>
                        <p>Your little moments start here.</p>
                        <button type="button" id="openCameraBtn">Open Camera</button>
                    </div>
                </div>

                <!-- PHOTO PANEL -->
                <aside class="photo-section">

                    <p id="photoCounter" hidden>PHOTO 0 / 3</p>

                    <!-- THREE PHOTO SLOTS + UPLOAD -->
                    <div class="strip">
                        <div class="photo-slot" id="slot1"><span>PHOTO 01</span></div>
                        <div class="photo-slot" id="slot2"><span>PHOTO 02</span></div>
                        <div class="photo-slot" id="slot3"><span>PHOTO 03</span></div>

                        <label class="upload-slot" for="photo-upload">
                            Upload Photo
                            <input type="file" id="photo-upload" accept="image/*" hidden>
                        </label>
                    </div>

                    <!-- CAMERA BUTTONS -->
                    <div class="actions">
                        <button type="button" id="takePhotoBtn" disabled>Take Photo</button>
                        <button type="button" id="continueBtn" data-edit-url="{{ url('/editor') }}" disabled>Continue to
                            Edit Photo</button>
                        <button type="button" id="deleteAllBtn">Delete All</button>
                    </div>

                    <!-- FILTERS -->
                    <section class="filters-section">
                        <h2 class="filters-heading" id="filters-heading">Filters</h2>

                        <div class="filters">
                            <button class="filter-btn active" type="button" data-filter="original">
                                <img src="{{ asset('images/filters/filter-original.png') }}" alt="">
                                <span>Original</span>
                            </button>
                            <button class="filter-btn" type="button" data-filter="smooth">
                                <img src="{{ asset('images/filters/filter-smooth.png') }}" alt="">
                                <span>Smooth</span>
                            </button>
                            <button class="filter-btn" type="button" data-filter="vintage">
                                <img src="{{ asset('images/filters/filter-vintage.png') }}" alt="">
                                <span>Vintage</span>
                            </button>
                            <button class="filter-btn" type="button" data-filter="bw">
                                <img src="{{ asset('images/filters/filter-bw.png') }}" alt="">
                                <span>B&amp;W</span>
                            </button>
                            <button class="filter-btn" type="button" data-filter="sepia">
                                <img src="{{ asset('images/filters/filter-sepia.png') }}" alt="">
                                <span>Sepia</span>
                            </button>
                            <button class="filter-btn" type="button" data-filter="grayscale">
                                <img src="{{ asset('images/filters/filter-grayscale.png') }}" alt="">
                                <span>Grayscale</span>
                            </button>
                        </div>
                    </section>

                </aside>

            </section>

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <div class="text-wrapper-4">© 2026 Postal Club</div>
            <p class="p">A little piece of today, kept with love.</p>
            <div class="text-wrapper-5">NO POSTAGE NEEDED.</div>
        </footer>

    </div>

    <!-- CAMERA SCRIPT -->
    <script>
        const camera = document.getElementById('camera');
        const cameraPlaceholder = document.getElementById('cameraPlaceholder');

        const openCameraBtn = document.getElementById('openCameraBtn');
        const takePhotoBtn = document.getElementById('takePhotoBtn');
        const deleteAllBtn = document.getElementById('deleteAllBtn');
        const continueBtn = document.getElementById('continueBtn');

        const photoCanvas = document.getElementById('photoCanvas');
        const photoCounter = document.getElementById('photoCounter');
        const uploadInput = document.getElementById('photo-upload');

        const photoSlots = [
            document.getElementById('slot1'),
            document.getElementById('slot2'),
            document.getElementById('slot3')
        ];

        const filterButtons = document.querySelectorAll('.filter-btn');

        let cameraStream = null;
        let selectedFilter = 'original';

        // Tiga slot foto
        let capturedPhotos = [null, null, null];

        // Menandai slot yang sedang di-retake
        let retakeIndex = null;

        const filters = {
            original: 'none',
            smooth: 'brightness(105%) contrast(90%)',
            vintage: 'sepia(40%) contrast(90%) brightness(95%)',
            bw: 'grayscale(100%) contrast(150%)',
            sepia: 'sepia(100%)',
            grayscale: 'grayscale(100%)'
        };

        // sessionStorage cuma muat sekitar 5 MB, jadi foto diperkecil dulu
        const MAX_SIZE = 1200;

        function toPhotoData(source, width, height) {
            const scale = Math.min(1, MAX_SIZE / Math.max(width, height));

            photoCanvas.width = Math.round(width * scale);
            photoCanvas.height = Math.round(height * scale);

            const context = photoCanvas.getContext('2d');
            context.filter = filters[selectedFilter];
            context.drawImage(source, 0, 0, photoCanvas.width, photoCanvas.height);
            context.filter = 'none';

            return photoCanvas.toDataURL('image/jpeg', 0.85);
        }

        // Ambil lagi foto yang sudah ada (misalnya setelah klik Retake di editor)
        try {
            const saved = JSON.parse(sessionStorage.getItem('capturedPhotos') || '[]');
            capturedPhotos = [0, 1, 2].map(i => saved[i] || null);
        } catch (error) {
            console.error('Storage error:', error);
        }

        // Menghitung jumlah foto
        function getPhotoCount() {
            return capturedPhotos.filter(photo => photo !== null).length;
        }

        // Memperbarui tombol kamera
        function updateTakeButton() {
            const allSlotsFilled = getPhotoCount() === 3;

            takePhotoBtn.disabled = !cameraStream ||
                (allSlotsFilled && retakeIndex === null);

            takePhotoBtn.textContent =
                retakeIndex !== null ? 'Retake Photo' : 'Take Photo';
        }

        // Memperbarui jumlah foto
        function updatePhotoCounter() {
            const count = getPhotoCount();

            photoCounter.textContent = `PHOTO ${count} / 3`;
            photoCounter.hidden = count === 0;

            // Continue aktif kalau sudah ada minimal 1 foto
            continueBtn.disabled = count === 0;
        }

        // Membuka kamera
        openCameraBtn.addEventListener('click', async function () {
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user' },
                    audio: false
                });

                camera.srcObject = cameraStream;

                await camera.play();

                camera.hidden = false;
                cameraPlaceholder.hidden = true;

                updateTakeButton();

            } catch (error) {
                console.error('Camera error:', error);

                alert('Tidak bisa mengakses kamera. Pastikan izin kamera sudah diberikan.');
            }
        });

        // Memilih filter
        function applyFilter(filter) {
            if (!Object.prototype.hasOwnProperty.call(filters, filter)) {
                return;
            }

            selectedFilter = filter;

            camera.style.filter = filters[filter];

            filterButtons.forEach(button => {
                button.classList.toggle('active', button.dataset.filter === filter);
            });
        }

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                applyFilter(this.dataset.filter);
            });
        });

        // Menampilkan foto pada slot
        function renderPhotoSlot(index) {
            const currentSlot = photoSlots[index];
            currentSlot.innerHTML = '';

            if (capturedPhotos[index]) {

                const image = document.createElement('img');
                image.src = capturedPhotos[index];
                image.alt = `Photo ${index + 1}`;

                currentSlot.appendChild(image);

                const retakeButton = document.createElement('button');

                retakeButton.type = 'button';
                retakeButton.className = 'retake-button';
                retakeButton.textContent = '↻';
                retakeButton.setAttribute('aria-label', `Retake photo ${index + 1}`);

                retakeButton.addEventListener('click', function () {
                    retakeIndex = index;


                    camera.hidden = false;
                    cameraPlaceholder.hidden = true;


                    if (!cameraStream) {
                        openCameraBtn.click();
                    }

                    updateTakeButton();


                    camera.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                });

                currentSlot.appendChild(retakeButton);

            } else {
                const placeholder = document.createElement('span');
                placeholder.textContent = `PHOTO 0${index + 1}`;

                currentSlot.appendChild(placeholder);
            }
        }

        // Mengambil foto dari kamera
        function takePhoto() {
            if (!cameraStream || camera.videoWidth === 0) {
                alert('Please open your camera first!');
                return;
            }

            const currentIndex = retakeIndex !== null
                ? retakeIndex
                : capturedPhotos.findIndex(photo => photo === null);

            if (currentIndex === -1) {
                alert('You have already taken 3 photos!');
                return;
            }

            const photoData = toPhotoData(camera, camera.videoWidth, camera.videoHeight);

            capturedPhotos[currentIndex] = photoData;
            sessionStorage.setItem('capturedPhotos', JSON.stringify(capturedPhotos));

            renderPhotoSlot(currentIndex);
            updatePhotoCounter();

            retakeIndex = null;
            updateTakeButton();
        }

        takePhotoBtn.addEventListener('click', takePhoto);

        // Upload foto dari perangkat
        uploadInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                uploadInput.value = '';
                return;
            }

            const emptyIndex = capturedPhotos.findIndex(photo => photo === null);

            if (emptyIndex === -1) {
                alert('All photo slots are full. Please delete or retake a photo first.');
                uploadInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                const image = new Image();

                image.onload = function () {
                    capturedPhotos[emptyIndex] = toPhotoData(image, image.naturalWidth, image.naturalHeight);
                    sessionStorage.setItem('capturedPhotos', JSON.stringify(capturedPhotos));

                    renderPhotoSlot(emptyIndex);
                    updatePhotoCounter();
                    updateTakeButton();

                    uploadInput.value = '';
                };

                image.src = e.target.result;
            };

            reader.readAsDataURL(file);
        });

        // Lanjut ke halaman edit
        continueBtn.addEventListener('click', function () {
            if (getPhotoCount() === 0) {
                return;
            }

            try {
                sessionStorage.setItem(
                    'capturedPhotos',
                    JSON.stringify(capturedPhotos)
                );
            } catch (error) {
                console.error('Storage error:', error);
                alert('Foto terlalu besar untuk dibawa ke halaman edit. Coba pakai foto yang lebih kecil.');
                return;
            }

            window.location.href = continueBtn.dataset.editUrl;
        });

        // Delete semua foto
        deleteAllBtn.addEventListener('click', function () {
            if (getPhotoCount() === 0) {
                alert('There are no photos to delete!');
                return;
            }

            if (!confirm('Are you sure you want to delete all photos?')) {
                return;
            }

            capturedPhotos = [null, null, null];
            sessionStorage.removeItem('capturedPhotos');
            sessionStorage.removeItem('postalClubPhotos');

            photoSlots.forEach((slot, index) => {
                renderPhotoSlot(index);
            });

            retakeIndex = null;

            updatePhotoCounter();
            updateTakeButton();
        });

        // Kondisi awal halaman
        photoSlots.forEach((slot, index) => {
            renderPhotoSlot(index);
        });

        updatePhotoCounter();
        updateTakeButton();

        // Hentikan kamera ketika halaman ditinggalkan
        window.addEventListener('beforeunload', function () {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
            }
        });
    </script>

</body>

</html>