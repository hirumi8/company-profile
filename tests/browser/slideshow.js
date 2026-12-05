async function testSlideshow() {
    const slider = document.querySelector('.project-slideshow');
    const choices = [...slider.querySelectorAll('.slide-selectors button')];
    const play = slider.querySelector('.slideshow-play');
    const next = slider.querySelector('.slide-next');
    const previous = slider.querySelector('.slide-previous');
    const number = slider.querySelector('#slide-number');
    const assert = (condition, message) => { if (!condition) throw new Error(message); };
    assert(!document.hidden, 'Tab pengujian harus terlihat untuk menguji autoplay');
    const waitFor = async (condition, message, timeout = 4500) => {
        const start = Date.now();
        while (!condition()) {
            if (Date.now() - start > timeout) throw new Error(message);
            await new Promise(resolve => setTimeout(resolve, 50));
        }
    };

    if (play.getAttribute('aria-label') === 'Jeda slideshow') play.click();
    choices[0].click();
    await waitFor(() => number.textContent === '01', 'Foto awal tidak tampil');
    next.click();
    await waitFor(() => number.textContent === '02', 'Tombol berikutnya gagal');
    assert(slider.querySelector('#slide-title').textContent === 'Tambang Emas Banyuwangi', 'Caption tidak sesuai foto');
    assert(choices[1].getAttribute('aria-pressed') === 'true', 'Indikator tidak diperbarui');
    assert(slider.querySelector('#slideshow-image').src === choices[1].dataset.image, 'Gambar tidak diperbarui');
    previous.click();
    await waitFor(() => number.textContent === '01', 'Tombol sebelumnya gagal');
    previous.click();
    await waitFor(() => number.textContent === '04', 'Navigasi melingkar gagal');
    choices[0].click();
    await waitFor(() => number.textContent === '01', 'Pemilihan foto gagal');
    next.click();
    next.click();
    next.click();
    await waitFor(() => number.textContent === '04', 'Klik cepat tidak mencapai foto yang diminta');
    assert(slider.querySelectorAll('.slide-fallback').length === 0, 'Foto transisi tertinggal');
    assert(!slider.querySelector('.slideshow-canvas') || slider.querySelector('.slideshow-canvas').hidden, 'Kanvas transisi belum disembunyikan');
    play.focus();
    play.click();
    await waitFor(() => number.textContent === '01', 'Putar otomatis gagal', 13000);
    play.click();
    assert(play.getAttribute('aria-label') === 'Lanjutkan slideshow', 'Jeda gagal');
    assert(slider.querySelector('.slide-caption').getAttribute('aria-live') === 'polite', 'Pengumuman caption tidak aktif saat jeda');
    assert(document.documentElement.scrollWidth <= document.documentElement.clientWidth, 'Halaman meluap horizontal');

    return { passed: true, checks: ['next', 'previous', 'wrap', 'caption', 'image', 'indicator', 'rapid clicks', 'cleanup', 'autoplay', 'pause', 'overflow'] };
}
