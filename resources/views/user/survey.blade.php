<x-layout>

    <!-- Header Section -->
    <section class="relative z-10 overflow-hidden bg-primary py-20 lg:py-[100px]">
        <div class="container mx-auto">
            <div class="relative overflow-hidden">
                <div class="-mx-4 flex flex-wrap items-stretch">
                    <div class="w-full px-4">
                        <div class="mx-auto max-w-[570px] text-center">
                            <h2 class="mb-2.5 text-3xl mt-10 font-bold text-white md:text-[40px] md:leading-[1.44]">
                                <span>Halaman Survei</span>
                            </h2>
                            <p class="mx-auto mb-6 max-w-[515px] text-base leading-[1.5] text-white">
                                Kami menghargai pendapat Anda! Silakan pilih survei di bawah ini untuk memberikan
                                masukan dan membantu kami meningkatkan layanan kami.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mx-auto">
                <form method="GET" action="{{ route('user.survey') }}" class="space-y-6">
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

    <!-- Search and Filter Section -->
    <section id="surveys"
        class="relative z-20 overflow-hidden bg-gray-100 pb-12 pt-12 dark:bg-dark lg:pb-[90px] lg:pt-[50px]">
        <div class="container mx-auto">
            <div class="-mx-4 flex flex-wrap">
                <div class="w-full px-4">
                    <div class="mx-auto mb-12 flex justify-between items-center">
                        <h4
                            class="mb-3 text-3xl font-bold text-dark dark:text-white sm:text-4xl md:text-[20px] md:leading-[1.2]">
                            Daftar Survey
                        </h4>
                        <form method="GET" action="{{ route('user.survey') }}" class="flex space-x-4">
                            <!-- Status Filter -->
                            <select name="status" id="statusFilter"
                                class="px-4 py-2 rounded-lg border-2 border-gray-300 bg-white text-gray-700 focus:outline-none focus:border-blue-500"
                                onchange="this.form.submit()">
                                <option value="" class="text-gray-700">Semua Status</option>
                                <option value="OnGoing" {{ request('status') == 'OnGoing' ? 'selected' : '' }}>On Going
                                </option>
                                <option value="Done" {{ request('status') == 'Done' ? 'selected' : '' }}>Done</option>
                                <option value="Expired" {{ request('status') == 'Expired' ? 'selected' : '' }}>Expired
                                </option>
                            </select>

                            <!-- Category Filter -->
                            <select name="kategori" id="categoryFilter"
                                class="px-4 py-2 rounded-lg border-2 border-gray-300 bg-white text-gray-700 focus:outline-none focus:border-blue-500"
                                onchange="this.form.submit()">
                                <option value="" class="text-gray-700">Semua Kategori</option>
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
            <div class="-mx-4 flex flex-wrap justify-center" id="surveyList">

                @if($surveys->isEmpty())
                    <div class="w-full text-center">
                        <p class="text-lg text-gray-700 dark:text-gray-300">Tidak ada survei yang ditemukan berdasarkan
                            kriteria pencarian.</p>
                    </div>
                @else
                            @foreach($surveys as $survey)
                                        <div class="w-full px-4 md:w-1/2 lg:w-1/3 survey-item wow fadeInUp" data-wow-delay=".2s"
                                            data-status="{{ $survey->status }}" data-category="{{ $survey->kategori }}">
                                            <div class="relative z-10 mb-5 overflow-hidden rounded-xl bg-white px-8 py-10 shadow-lg dark:bg-dark-2 sm:p-12 lg:px-6 lg:py-10 xl:p-14 cursor-pointer"
                                                onclick="openModal('{{ $survey->judul }}', '{{ $survey->deskripsi }}', '{{ $survey->status }}', '{{ $survey->kategori }}', '{{ $survey->link_google_form }}')">
                                                @php
                                                    // Menentukan warna berdasarkan status
                                                    $statusColor = '';
                                                    switch ($survey->status) {
                                                        case 'OnGoing':
                                                            $statusColor = 'bg-green-100 text-green-800';
                                                            break;
                                                        case 'Done':
                                                            $statusColor = 'bg-orange-100 text-orange-800';
                                                            break;
                                                        case 'Expired':
                                                            $statusColor = 'bg-red-100 text-red-800';
                                                            break;
                                                        default:
                                                            $statusColor = 'bg-gray-100 text-gray-800';
                                                    }
                                                @endphp
                                                <div
                                                    class="absolute right-0 top-4 inline-block rounded-bl-md rounded-tl-md {{ $statusColor }} px-3 py-1 text-base font-medium">
                                                    {{ $survey->status }}
                                                </div>

                                                <h2 class="mb-2 text-xl font-semibold text-dark dark:text-white" title="{{ $survey->judul }}">
                                                    <span class="text-xl font-medium truncate"
                                                        style="display: block; max-height: 2.5em; overflow: hidden; text-overflow: ellipsis;">{{ $survey->judul }}</span>
                                                </h2>
                                                <div class="mb-3">
                                                    <div class="flex flex-col gap-[14px] min-h-[50px]">
                                                        <p class="text-base text-body-color dark:text-dark-6"
                                                            title="{{ $survey->deskripsi ?? 'Tidak ada deskripsi.' }}"
                                                            style="max-height: 5em; overflow: hidden; text-overflow: ellipsis;">
                                                            {{ Illuminate\Support\Str::limit($survey->deskripsi, 60, '...') }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="absolute bottom-4 right-4 text-sm text-gray-500">
                                                    {{ $survey->kategori }}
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
                            <a href="{{ $surveys->previousPageUrl() }}"
                                class="px-3 py-2 ml-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-100 hover:text-gray-700 {{ $surveys->onFirstPage() ? 'cursor-not-allowed opacity-50' : '' }}"
                                aria-disabled="{{ $surveys->onFirstPage() }}">
                                <span class="sr-only">Previous</span>
                                &laquo;
                            </a>
                        </li>
                        @for ($i = 1; $i <= $surveys->lastPage(); $i++)
                            <li>
                                <a href="{{ $surveys->url($i) }}"
                                    class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 {{ $i == $surveys->currentPage() ? 'bg-white text-gray-700' : '' }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor
                        <li>
                            <a href="{{ $surveys->nextPageUrl() }}"
                                class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-100 hover:text-gray-700 {{ $surveys->hasMorePages() ? '' : 'cursor-not-allowed opacity-50' }}"
                                aria-disabled="{{ !$surveys->hasMorePages() }}">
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
    <div id="surveyModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg p-6 max-w-lg w-full">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4"></h2>
            <p id="modalDescription" class="mb-4"></p>
            <p id="modalStatus" class="mb-2 font-semibold"></p>
            <p id="modalCategory" class="mb-4 text-sm text-gray-500"></p>
            <a id="modalLink" href="#"
                class="inline-block rounded-md bg-primary px-7 py-2 text-center text-base font-medium text-white transition hover:bg-blue-dark">
                Mulai Survei
            </a>
            <button onclick="closeModal()" class="mt-4 text-red-500">Tutup</button>
        </div>
    </div>

    <x-footer></x-footer>
   

    <script>
        function openModal(title, description, status, category, link) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalDescription').innerText = description;
            document.getElementById('modalStatus').innerText = 'Status: ' + status;
            document.getElementById('modalCategory').innerText = 'Kategori: ' + category;
            document.getElementById('modalLink').setAttribute('href', link);
            document.getElementById('surveyModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('surveyModal').classList.add('hidden');
        }

        function filterSurveys() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const categoryFilter = document.getElementById('categoryFilter').value;
            const surveyItems = document.querySelectorAll('.survey-item');

            surveyItems.forEach(item => {
                const title = item.querySelector('h2').innerText.toLowerCase();
                const status = item.getAttribute('data-status');
                const category = item.getAttribute('data-category');

                const matchesSearch = title.includes(searchInput);
                const matchesStatus = statusFilter ? status === statusFilter : true;
                const matchesCategory = categoryFilter ? category.includes(categoryFilter) : true;

                if (matchesSearch && matchesStatus && matchesCategory) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        console.log('Current theme in localStorage:', localStorage.getItem('theme'));
    </script>
</x-layout>