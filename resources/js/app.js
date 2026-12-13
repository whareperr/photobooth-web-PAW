import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


document.addEventListener('DOMContentLoaded', function () {

    // EDITOR PAGE - for NOTE & CHARACTER COUNTER

    const noteInput = document.getElementById('photo-note');
    const characterCounter = document.querySelector('.character-counter');

    if (noteInput && characterCounter) {

        // Mengambil note yang sebelumnya tersimpan
        const savedNote = sessionStorage.getItem('photoNote');

        if (savedNote !== null) {
            noteInput.value = savedNote;
        }

        // Memperbarui jumlah karakter
        function updateCharacterCounter() {
            const currentLength = noteInput.value.length;
            characterCounter.textContent = `${currentLength}/50 character`;
        }

        // Menyimpan note setiap kali pengguna mengetik
        noteInput.addEventListener('input', function () {
            sessionStorage.setItem('photoNote', noteInput.value);
            updateCharacterCounter();
        });

        updateCharacterCounter();
    }


    // EDITOR & FINAL PHOTO PAGE - to DISPLAY FRAME & PHOTOS on STRIP

    const FRAMES = ['chocolate', 'cream', 'powder-blue'];

    // Frame yang dipilih di halaman /frames
    function getFrameSlug() {
        const savedFrame = sessionStorage.getItem('selectedFrame');

        return FRAMES.includes(savedFrame) ? savedFrame : 'chocolate';
    }

    // Foto sementara sampai halaman kamera menyimpan foto asli
    function placeholderPhoto(number) {
        const svg =
            `<svg xmlns='http://www.w3.org/2000/svg' width='600' height='800'>` +
            `<rect width='600' height='800' fill='#CFE2E8'/>` +
            `<text x='300' y='420' font-size='64' text-anchor='middle' ` +
            `fill='#456C79' font-family='sans-serif'>Photo ${number}</text></svg>`;

        return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
    }

    // 3 foto dari kamera (sessionStorage 'capturedPhotos' berisi array 3 data URL)
    function getPhotos() {
        let savedPhotos = [];

        try {
            const photos =
                sessionStorage.getItem('capturedPhotos') ||
                sessionStorage.getItem('postalClubPhotos');

            savedPhotos = JSON.parse(photos || '[]');

            if (!Array.isArray(savedPhotos)) {
                savedPhotos = [];
            }
        } catch (error) {
            console.error('Gagal membaca foto:', error);
            savedPhotos = [];
        }

        return [0, 1, 2].map(function (index) {
            return savedPhotos[index] || placeholderPhoto(index + 1);
        });
    }

    document.querySelectorAll('.strip-preview').forEach(function (strip) {
        const frameImage = strip.querySelector('.strip-frame');
        const photos = getPhotos();

        if (frameImage) {
            frameImage.src = `/images/frames/${getFrameSlug()}.png`;
        }

        strip.querySelectorAll('.strip-photo').forEach(function (image, index) {
            image.src = photos[index];
        });
    });


    // FINAL PHOTO PAGE - to DISPLAY NOTE

    const finalNote = document.getElementById('final-note');

    if (finalNote) {
        const savedNote = sessionStorage.getItem('photoNote');

        finalNote.textContent = savedNote || '';
    }


    // FINAL PHOTO PAGE - to DISPLAY DATE

    document.querySelectorAll('[data-today]').forEach(function (dateElement) {
        dateElement.textContent = new Date().toLocaleDateString('en-GB');
    });


    // FINAL PHOTO PAGE - this for LAYER INTERACTION
    const photoLayer = document.querySelector('.photo-layer');
    const postcardLayer = document.querySelector('.postcard-layer');

    if (photoLayer && postcardLayer) {

        // Foto berada di depan saat halaman pertama dibuka
        photoLayer.classList.add('is-front');
        postcardLayer.classList.remove('is-front');

        photoLayer.addEventListener('click', function () {
            photoLayer.classList.add('is-front');
            postcardLayer.classList.remove('is-front');
        });

        postcardLayer.addEventListener('click', function () {
            postcardLayer.classList.add('is-front');
            photoLayer.classList.remove('is-front');
        });
    }


    // "take photo again" = mulai dari awal, hapus foto & note lama
    const backLink = document.querySelector('.final-back');

    if (backLink) {
        backLink.addEventListener('click', function () {
            sessionStorage.removeItem('capturedPhotos');
            sessionStorage.removeItem('postalClubPhotos');
            sessionStorage.removeItem('photoNote');
        });
    }


    // FINAL PHOTO PAGE - to DOWNLOAD

    const downloadButton = document.querySelector('.download-button');

    if (downloadButton) {

        function loadImage(src) {
            return new Promise(function (resolve, reject) {
                const image = new Image();

                image.onload = function () { resolve(image); };
                image.onerror = reject;
                image.src = src;
            });
        }

        downloadButton.addEventListener('click', async function () {

            // Ukuran gambar frame dan posisi 3 jendela fotonya
            const width = 1219;
            const height = 4800;
            const windowBox = { x: 109, w: 1020, h: 1360, ys: [320, 1720, 3120] };

            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;

            const context = canvas.getContext('2d');
            const photos = getPhotos();

            try {
                for (let i = 0; i < 3; i++) {
                    const photo = await loadImage(photos[i]);

                    // foto dipotong dari tengah supaya pas di jendela
                    const scale = Math.max(windowBox.w / photo.width, windowBox.h / photo.height);
                    const cropWidth = windowBox.w / scale;
                    const cropHeight = windowBox.h / scale;
                    const cropX = (photo.width - cropWidth) / 2;
                    const cropY = (photo.height - cropHeight) / 2;

                    context.drawImage(
                        photo, cropX, cropY, cropWidth, cropHeight,
                        windowBox.x, windowBox.ys[i], windowBox.w, windowBox.h
                    );
                }

                const frame = await loadImage(`/images/frames/${getFrameSlug()}.png`);
                context.drawImage(frame, 0, 0, width, height);

                canvas.toBlob(function (blob) {
                    const link = document.createElement('a');

                    link.href = URL.createObjectURL(blob);
                    link.download = 'my-photobooth.png';

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    URL.revokeObjectURL(link.href);
                }, 'image/png');

            } catch (error) {
                console.error('Gagal membuat gambar untuk download:', error);
            }
        });

    }

});

