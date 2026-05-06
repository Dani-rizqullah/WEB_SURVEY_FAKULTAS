<x-layout>

  <!-- Header Section -->
  <section class="relative z-10 overflow-hidden bg-primary py-20 lg:py-[100px]">
    <div class="container mx-auto">
      <div class="relative overflow-hidden">
        <div class="-mx-4 flex flex-wrap items-stretch">
          <div class="w-full px-4">
            <div class="mx-auto max-w-[570px] text-center">
              <h2 class="mb-2.5 text-3xl mt-10 font-bold text-white md:text-[40px] md:leading-[1.44]">
                <span>Halaman Laporan</span>
              </h2>
              <p class="mx-auto mb-6 max-w-[515px] text-base leading-[1.5] text-white">
                Berikut laporan kami terkait Survey|Monev|Akreditasi di fakultas Sains dna Teknologi Universitas Islam
                Negeri AR-Raniry
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="container mx-auto">
        <form method="GET" action="{{ route('user.laporan') }}" class="space-y-6">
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
  <section id="reports"
    class="relative z-20 overflow-hidden bg-gray-100 pb-12 pt-12 dark:bg-dark lg:pb-[90px] lg:pt-[50px]">
    <div class="container mx-auto">
      <div class="-mx-4 flex flex-wrap">
        <div class="w-full px-4">
          <div class="mx-auto mb-12 flex justify-between items-center">
            <h4 class="mb-3 text-3xl font-bold text-dark dark:text-white sm:text-4xl md:text-[20px] md:leading-[1.2]">
              Daftar report
            </h4>
            <form method="GET" action="{{ route('user.laporan') }}" class="flex space-x-4">
              <!-- kategori Filter -->
              <select name="kategori" id="kategoriFilter"
                class="px-4 py-2 rounded-lg border-2 border-gray-300 bg-white text-gray-700 focus:outline-none focus:border-blue-500"
                onchange="this.form.submit()">
                <option value="" class="text-gray-700">Semua kategori</option>
                <option value="Survey" {{ request('kategori') == 'Survey' ? 'selected' : '' }}>Survey
                </option>
                <option value="Monev" {{ request('kategori') == 'Monev' ? 'selected' : '' }}>Monev</option>
                <option value="Aktreditasi" {{ request('kategori') == 'Aktreditasi' ? 'selected' : '' }}>Aktreditasi
                </option>
              </select>

            </form>
          </div>
        </div>
      </div>
      <div class="-mx-4 flex flex-wrap justify-center" id="reportList">

        @if($reports->isEmpty())
      <div class="w-full text-center">
        <p class="text-lg text-gray-700 dark:text-gray-300">Tidak ada Laporan yang ditemukan berdasarkan
        kriteria pencarian.</p>
      </div>
    @else
      @foreach($reports as $report)
      <div class="w-full px-4 md:w-1/2 lg:w-1/3 report-item wow fadeInUp" data-wow-delay=".2s"
      data-kategori="{{ $report->kategori }}" data-category="{{ $report->kategori }}">
      <div
      class="relative z-10 mb-5 overflow-hidden rounded-xl bg-white px-8 py-10 shadow-lg dark:bg-dark-2 sm:p-12 lg:px-6 lg:py-10 xl:p-14 cursor-pointer"
      onclick="openModal('{{ addslashes($report->judul) }}', '{{ addslashes($report->deskripsi) }}', '{{ addslashes($report->kategori) }}', '{{ $report->upload_method }}', '{{ $report->file_path }}', '{{ $report->link_drive }}')">
      @php
    // Menentukan warna berdasarkan kategori
    $kategoriColor = '';
    switch ($report->kategori) {
      case 'Survey':
      $kategoriColor = 'bg-green-100 text-green-800';
      break;
      case 'Monev':
      $kategoriColor = 'bg-orange-100 text-orange-800';
      break;
      case 'Akreditasi':
      $kategoriColor = 'bg-red-100 text-red-800';
      break;
      default:
      $kategoriColor = 'bg-gray-100 text-gray-800';
    }
  @endphp
      <div
        class="absolute right-0 top-4 inline-block rounded-bl-md rounded-tl-md {{ $kategoriColor }} px-3 py-1 text-base font-medium">
        {{ $report->kategori }}
      </div>

      <h2 class="mb-2 text-xl font-semibold text-dark dark:text-white" title="{{ $report->judul }}">
        <span class="text-xl font-medium truncate"
        style="display: block; max-height: 2.5em; overflow: hidden; text-overflow: ellipsis;">{{ $report->judul }}</span>
      </h2>
      <div class="mb-3">
        <div class="flex flex-col gap-[14px] min-h-[50px]">
        <p class="text-base text-body-color dark:text-dark-6"
        title="{{ $report->deskripsi ?? 'Tidak ada deskripsi.' }}"
        style="max-height: 5em; overflow: hidden; text-overflow: ellipsis;">
        {{ Illuminate\Support\Str::limit($report->deskripsi, 60, '...') }}
        </p>
        </div>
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
              <a href="{{ $reports->previousPageUrl() }}"
                class="px-3 py-2 ml-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-100 hover:text-gray-700 {{ $reports->onFirstPage() ? 'cursor-not-allowed opacity-50' : '' }}"
                aria-disabled="{{ $reports->onFirstPage() }}">
                <span class="sr-only">Previous</span>
                &laquo;
              </a>
            </li>
            @for ($i = 1; $i <= $reports->lastPage(); $i++)
        <li>
          <a href="{{ $reports->url($i) }}"
          class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 {{ $i == $reports->currentPage() ? 'bg-white text-gray-700' : '' }}">
          {{ $i }}
          </a>
        </li>
      @endfor
            <li>
              <a href="{{ $reports->nextPageUrl() }}"
                class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-100 hover:text-gray-700 {{ $reports->hasMorePages() ? '' : 'cursor-not-allowed opacity-50' }}"
                aria-disabled="{{ !$reports->hasMorePages() }}">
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
      <p id="modalkategori" class="mb-2 font-semibold"></p>
      <a id="modalLink" href="#" target="_blank"
        class="inline-block rounded-md bg-primary px-7 py-2 text-center text-base font-medium text-white transition hover:bg-blue-dark">
        lihat
      </a>
      <button onclick="closeModal()"
        class="inline-block rounded-md mx-4 px-7 py-2 text-center text-base font-medium bg-red-100 text-red-500">Tutup</button>
    </div>
  </div>

  <x-footer></x-footer>
  

  <script>
    function openModal(title, description, kategori, uploadMethod, filePath, linkDrive) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDescription').innerText = description;
    document.getElementById('modalkategori').innerText = 'Kategori: ' + kategori;

    // Determine the link based on the upload method
    let link;
    if (uploadMethod === 'upload' && filePath) {
      link = "{{ asset('storage') }}/" + filePath; // Use asset for uploaded files
    } else if (uploadMethod === 'drive' && linkDrive) {
        link = linkDrive; // Use the drive link
    } else {
        link = '#'; // Fallback if no link is available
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
      const reportItems = document.querySelectorAll('.report-item');

      reportItems.forEach(item => {
        const title = item.querySelector('h2').innerText.toLowerCase();
        const kategori = item.getAttribute('data-kategori');

        const matchesSearch = title.includes(searchInput);
        const matcheskategori = kategoriFilter ? kategori === kategoriFilter : true;

        if (matchesSearch && matcheskategori && matchesCategory) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
      });
    }
    console.log('Current theme in localStorage:', localStorage.getItem('theme'));
  </script>
</x-layout>