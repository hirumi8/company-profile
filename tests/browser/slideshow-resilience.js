async function testSlideshowResilience() {
    const slider = document.querySelector('.project-slideshow');
    const choices = [...slider.querySelectorAll('.slide-selectors button')];
    const play = slider.querySelector('.slideshow-play');
    const image = slider.querySelector('#slideshow-image');
    const number = slider.querySelector('#slide-number');
    const assert = (condition, message) => { if (!condition) throw new Error(message); };
    const waitFor = async (condition, message) => {
        const start = Date.now();
        while (!condition()) {
            if (Date.now() - start > 5500) throw new Error(message);
            await new Promise(resolve => setTimeout(resolve, 40));
        }
    };
    if (play.getAttribute('aria-label') === 'Jeda slideshow') play.click();
    choices[0].click();
    await waitFor(() => number.textContent === '01', 'Foto awal gagal');
    const original = choices[1].dataset.image;
    choices[1].dataset.image = 'data:image/png;base64,invalid';
    choices[1].click();
    await waitFor(() => !slider.querySelector('.slideshow-error').hidden, 'Kesalahan gambar tidak ditampilkan');
    assert(number.textContent === '01' && image.complete && image.naturalWidth > 0, 'Foto lama hilang saat gagal memuat');
    assert(play.getAttribute('aria-label') === 'Lanjutkan slideshow', 'Autoplay tidak berhenti saat error');
    choices[1].dataset.image = original;
    choices[1].click();
    await waitFor(() => number.textContent === '02', 'Tidak pulih setelah kegagalan gambar');
    assert(slider.querySelector('.slideshow-error').hidden, 'Pesan error tidak dibersihkan');

    const canvas = slider.querySelector('canvas');
    const context = canvas?.getContext('webgl');
    const extension = context?.getExtension('WEBGL_lose_context');
    if (extension) {
        choices[2].click();
        await waitFor(() => !canvas.hidden, 'Transisi WebGL tidak mulai');
        extension.loseContext();
        await waitFor(() => number.textContent === '03' && canvas.hidden, 'Kehilangan konteks menyebabkan transisi macet');
        choices[3].click();
        await waitFor(() => !!slider.querySelector('.slide-fallback'), 'Fallback tidak berjalan');
        await waitFor(() => number.textContent === '04', 'Fallback tidak selesai');
    }
    assert(slider.querySelectorAll('.slide-fallback').length === 0, 'Elemen sementara tertinggal');
    return { passed: true, imageFailure: true, recovery: true, contextLoss: !!extension, fallback: !!extension };
}
