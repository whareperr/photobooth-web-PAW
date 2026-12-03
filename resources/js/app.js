document.addEventListener('DOMContentLoaded', function () {

    // =================================
    // EDITOR PAGE - NOTE & CHARACTER COUNTER
    // =================================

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


    // =================================
    // FINAL PHOTO PAGE - DISPLAY NOTE
    // =================================

    const finalNote = document.getElementById('final-note');

    if (finalNote) {
        const savedNote = sessionStorage.getItem('photoNote');

        finalNote.textContent = savedNote || '';
    }


    // =================================
    // FINAL PHOTO PAGE - LAYER INTERACTION
    // =================================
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

       // =================================
    // FINAL PHOTO PAGE - DOWNLOAD
    // =================================

    const downloadButton = document.querySelector('.download-button');
    const finalPhotoImage = document.querySelector('.final-photo-image');

    if (downloadButton && finalPhotoImage) {

        downloadButton.addEventListener('click', function () {

            const link = document.createElement('a');

            link.href = finalPhotoImage.src;
            link.download = 'my-photobooth.jpg';

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

        });

    }

});
