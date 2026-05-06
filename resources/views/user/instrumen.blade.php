<x-layout>

    <!-- Header Section -->
    <section class="relative z-10 overflow-hidden bg-primary py-20 lg:py-[100px]">
        <div class="container mx-auto">
            <div class="relative overflow-hidden">
                <div class="-mx-4 flex flex-wrap items-stretch">
                    <div class="w-full px-4">
                        <div class="mx-auto max-w-[570px] text-center">
                            <h2 class="mb-2.5 text-3xl mt-10 font-bold text-white md:text-[40px] md:leading-[1.44]">
                                <span>Halaman Instrumen</span>
                            </h2>
                            <p class="mx-auto mb-6 max-w-[515px] text-base leading-[1.5] text-white">
                                Berikut adalah daftar instrumen yang tersedia di fakultas Sains dan Teknologi
                                Universitas Islam Negeri AR-Raniry.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mx-auto">
                <form method="GET" action="{{ route('user.instrumen') }}" class="space-y-6">
                    <!-- Search Input -->
                    <div class="relative w-full max-w-2xl mx-auto">
                        <input type="text" name="search" id="searchInput" placeholder="Cari berdasarkan judul..."
                            class="w-full px-6 py-3 rounded-lg border-2 border-white/20 bg-white/10 text-white placeholder-white/50 focus:outline-none focus:border-white/40 focus:ring-2 focus:ring-white/20"
                            value="{{ request('search') }}">
                        <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-white/70 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Instrumen Section -->
    <section id="instrumen"
        class="relative z-20 overflow-hidden bg-gray-100 pb-12 pt-12 dark:bg-dark lg:pb-[90px] lg:pt-[50px]">
        <div class="container mx-auto">
            <div class="-mx-4 flex flex-wrap">
                <div class="w-full px-4">
                    <div class="mx-auto mb-12 flex justify-between items-center">
                        <h4
                            class="mb-3 text-3xl font-bold text-dark dark:text-white sm:text-4xl md:text-[20px] md:leading-[1.2]">
                            Daftar Instrumen
                        </h4>
                        <form method="GET" action="{{ route('user.instrumen') }}" class="flex space-x-4">
                            <!-- Kategori Filter -->
                            <select name="kategori" id="kategoriFilter"
                                class="px-4 py-2 rounded-lg border-2 border-gray-300 bg-white text-gray-700 focus:outline-none focus:border-blue-500"
                                onchange="this.form.submit()">
                                <option value="" class="text-gray-700">Semua kategori</option>
                                @php
                                    $categories = ['Mahasiswa', 'Dosen', 'Staf', 'Alumni', 'Stakeholder', 'Mitra Kerjasama', 'Pakar/Ahli'];
                                @endphp
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('kategori') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            <div class="-mx-4 flex flex-wrap justify-center" id="instrumenList">
                @if($instrumens->isEmpty())
                    <div class="w-full text-center">
                        <p class="text-lg text-gray-700 dark:text-gray-300">Tidak ada instrumen yang ditemukan berdasarkan
                            kriteria pencarian.</p>
                    </div>
                @else
                    @foreach($instrumens as $instrumen)
                        <div class="w-full px-4 md:w-1/2 lg:w-1/3 instrumen-item wow fadeInUp"
                            data-kategori="{{ $instrumen->survey->kategori }}">
                            <div class="relative z-10 mb-5 overflow-hidden rounded-xl bg-white px-8 py-10 shadow-lg dark:bg-dark-2 sm:p-12 lg:px-6 lg:py-10 xl:p-14 cursor-pointer"
                            onclick="openModal('{{ $instrumen->judul }}', '{{ $instrumen->deskripsi }}', '{{ $instrumen->survey->kategori }}', '{{ $instrumen->survey->judul }}', '{{ $instrumen->upload_method }}', '{{ $instrumen->file_path }}', '{{ $instrumen->link_drive }}')">
                                <h2 class="mb-2 text-xl font-semibold text-dark dark:text-white"
                                    title="{{ $instrumen->judul }}">
                                    <span class="text-xl font-medium truncate"
                                        style="display: block; max-height: 2.5em; overflow: hidden; text-overflow: ellipsis;">{{ $instrumen->judul }}</span>
                                </h2>
                                <div class="flex flex-col gap-[14px] min-h-[70px]">
                                    <p class="text-base text-body-color dark:text-dark-6"
                                        title="{{ $instrumen->deskripsi ?? 'Tidak ada deskripsi.' }}"
                                        style="max-height: 5em; overflow: hidden; text-overflow: ellipsis;">
                                        {{ Illuminate\Support\Str::limit($instrumen->deskripsi, 70, '...') }}
                                    </p>
                                </div>
                                @php
                                    // Menentukan warna berdasarkan status
                                    $CategoriColor = '';
                                    switch ($instrumen->survey->kategori) {
                                        case 'Mahasiswa':
                                            $CategoriColor = 'bg-green-100 text-green-800'; // Warna untuk Mahasiswa
                                            break;
                                        case 'Dosen':
                                            $CategoriColor = 'bg-blue-100 text-blue-800'; // Warna untuk Dosen
                                            break;
                                        case 'Staf':
                                            $CategoriColor = 'bg-yellow-100 text-yellow-800'; // Warna untuk Staf
                                            break;
                                        case 'Alumni':
                                            $CategoriColor = 'bg-purple-100 text-purple-800'; // Warna untuk Alumni
                                            break;
                                        case 'Stakeholder':
                                            $CategoriColor = 'bg-orange-100 text-orange-800'; // Warna untuk Stakeholder
                                            break;
                                        case 'Mitra Kerjasama':
                                            $CategoriColor = 'bg-teal-100 text-teal-800'; // Warna untuk Mitra Kerjasama
                                            break;
                                        case 'Pakar/Ahli':
                                            $CategoriColor = 'bg-red-100 text-red-800'; // Warna untuk Pakar/Ahli
                                            break;
                                        default:
                                            $CategoriColor = 'bg-gray-100 text-gray-800'; // Warna default
                                    }
                                @endphp
                                <div class="absolute right-0 top-4 inline-block rounded-bl-md rounded-tl-md {{ $CategoriColor }} px-3 py-1 text-base font-medium">
                                    <span class="text-gray-500">{{ $instrumen->survey->kategori }}</span>
                                </div>
                                <div class="text-sm flex justify-between mt-4 display: block; max-height: 2.5em; overflow: hidden; text-overflow: ellipsis;">
                                    <span class="text-gray-500">Berdasarkan Survey : {{ $instrumen->survey->judul }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                <nav aria-label="Page navigation">
                    <ul class="inline-flex -space-x-px">
                        <li>
                            <a href="{{ $instrumens->previousPageUrl() }}"
                                class="px-3 py-2 ml-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-100 hover:text-gray-700 {{ $instrumens->onFirstPage() ? 'cursor-not-allowed opacity-50' : '' }}"
                                aria-disabled="{{ $instrumens->onFirstPage() }}">
                                <span class="sr-only">Previous</span>
                                &laquo;
                            </a>
                        </li>
                        @for ($i = 1; $i <= $instrumens->lastPage(); $i++)
                            <li>
                                <a href="{{ $instrumens->url($i) }}"
                                    class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 {{ $i == $instrumens->currentPage() ? 'bg-white text-gray-700' : '' }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor
                        <li>
                            <a href="{{ $instrumens->nextPageUrl() }}"
                                class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-100 hover:text-gray-700 {{ $instrumens->hasMorePages() ? '' : 'cursor-not-allowed opacity-50' }}"
                                aria-disabled="{{ !$instrumens->hasMorePages() }}">
                                <span class="sr-only">Next</span>
                                &raquo;
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div id="reportModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg p-6 max-w-lg w-full">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4"></h2>
            <p id="modalDescription" class="mb-4"></p>
            <p id="modaljudulsurvey" class="mb-2 font-semibold"></p>
            <p id="modalkategori" class="mb-2 font-semibold"></p>
            <a id="modalLink" href="#" target="_blank"
                class="inline-block rounded-md bg-primary px-7 py-2 text-center text-base font-medium text-white transition hover:bg-blue-dark">lihat</a>
            <button onclick="closeModal()"
                class="inline-block rounded-md mx-4 px-7 py-2 text-center text -base font-medium bg-red-100 text-red-500">Tutup</button>
        </div>
    </div>

    <x-footer></x-footer>
    

    <script>
        function openModal(title, description, kategori, judul, uploadMethod, filePath, linkDrive) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDescription').innerText = description;
    document.getElementById('modalkategori').innerText = 'Kategori: ' + kategori;
    document.getElementById('modaljudulsurvey').innerText = 'Berdasarkan survey: ' + judul;

    // Atur link berdasarkan metode upload
    let link;
    if (uploadMethod === 'upload' && filePath) {
        link = "{{ asset('storage') }}/" + filePath; // Menggunakan asset untuk file yang diupload
    } else if (uploadMethod === 'drive' && linkDrive) {
        link = linkDrive; // Menggunakan link drive
    } else {
        link = '#'; // Tidak ada link yang tersedia
    }

    document.getElementById('modalLink').setAttribute('href', link);
    document.getElementById('reportModal').classList.remove('hidden');
}

        function closeModal() {
            document.getElementById('reportModal').classList.add('hidden');
        }

        function filterreports() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const kategoriFilter = document.getElementById('kategoriFilter').value;
            const instrumenItems = document.querySelectorAll('.instrumen-item');

            instrumenItems.forEach(item => {
                const title = item.querySelector('h2').innerText.toLowerCase();
                const kategori = item.getAttribute('data-kategori');

                const matchesSearch = title.includes(searchInput);
                const matchesKategori = kategoriFilter ? kategori === kategoriFilter : true;

                if (matchesSearch && matchesKategori) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        console.log('Current theme in localStorage:', localStorage.getItem('theme'));
    </script>
</x-layout>