<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <a class="footer-brand" href="{{ route('projects.index') }}" aria-label="Uniteda Arkato, beranda">
                <img src="{{ asset('image/arkato-logo.png') }}" alt="Uniteda Arkato" width="200" height="50" loading="lazy">
            </a>
            <div class="footer-links">
                <a href="{{ route('projects.index') }}#daftar-proyek">Portofolio</a>
                <a href="{{ route('company.equipment') }}">Armada</a>
                <a href="{{ route('company.contact') }}">Kontak</a>
                <a href="https://arkato.com/" target="_blank" rel="noopener noreferrer">Situs resmi Arkato <span class="visually-hidden">(tab baru)</span></a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Studi portofolio Uniteda Arkato</span>
            <span>Tugas Rekayasa Web</span>
            <span>Ivan Hilmi Hersony · NIM 251011701273</span>
        </div>
        <p class="study-note">Studi pembaruan website Arkato untuk tugas Rekayasa Web. Data dan foto bersumber dari arkato.com, diambil 17 Oktober 2026. Informasi mengikuti arsip sumber.</p>
    </div>
</footer>
