async function testSlideshowPlay() {
    const slider = document.querySelector('.project-slideshow');
    const play = slider.querySelector('.slideshow-play');
    const number = slider.querySelector('#slide-number');
    const assert = (condition, message) => { if (!condition) throw new Error(message); };
    const waitFor = async (condition, message, timeout = 4500) => {
        const start = Date.now();
        while (!condition()) {
            if (Date.now() - start > timeout) throw new Error(message);
            await new Promise(resolve => setTimeout(resolve, 40));
        }
    };
    assert(!document.hidden, 'Tab pengujian harus terlihat');
    assert(play.getAttribute('aria-label') === 'Jeda slideshow', 'Slideshow tidak aktif saat halaman dibuka');
    const initial = number.textContent;
    slider.dispatchEvent(new MouseEvent('mouseenter'));
    await waitFor(() => number.textContent !== initial, 'Foto tidak berganti otomatis tanpa klik', 10000);
    if (slider.querySelector('.slideshow-motion').checked) {
        assert(!slider.querySelector('canvas'), 'Pengurangan animasi tidak dihormati');
    } else {
        assert(!!slider.querySelector('canvas'), 'Transisi cair tidak aktif otomatis');
    }
    play.click();
    const paused = number.textContent;
    await new Promise(resolve => setTimeout(resolve, 7000));
    assert(number.textContent === paused, 'Foto terus berganti setelah dijeda');
    assert(play.getAttribute('aria-label') === 'Lanjutkan slideshow', 'Label tombol tidak sesuai keadaan jeda');
    play.click();
    await waitFor(() => number.textContent !== paused, 'Melanjutkan animasi gagal');
    const resumed = number.textContent;
    await waitFor(() => number.textContent !== resumed, 'Autoplay berhenti setelah transisi pertama', 13000);
    play.click();
    return { passed: true, checks: ['automatic start', 'hover does not block', 'motion preference', 'pause', 'resume', 'continued autoplay'] };
}
