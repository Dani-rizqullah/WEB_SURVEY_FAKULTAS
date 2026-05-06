<x-admin-layout>
  <!-- Header: Judul Halaman & Tombol Tambah Data -->
  <div class="flex flex-col md:flex-row items-center justify-between mb-6">
    <h4 class="text-lg font-semibold text-gray-600 dark:text-gray-300">
      Daftar Laporan
    </h4>
    <div class="mt-4 md:mt-0">
      <a href="{{ route('admin.report.create') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-300">
        Tambah Laporan
      </a>
    </div>
  </div>

  <!-- Table Data Wrapper -->
  <div class="w-full mb-8 overflow-x-auto rounded-lg shadow-md">
    <table class="min-w-full table-auto whitespace-nowrap tracking-wide">
      <thead>
        <tr
          class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
          <th class="px-4 py-3">Judul Laporan</th>
          <th class="px-4 py-3">Deskripsi</th>
          <th class="px-4 py-3">File</th>
          <th class="px-4 py-3">Dilihat</th>
          <th class="px-4 py-3">Tanggal Upload</th>
          <th class="px-4 py-3">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        @foreach ($reports as $report)
      <tr class="text-gray-700 dark:text-gray-400 hover:bg-[#f2f2f2] dark:hover:bg-gray-700">
      <tr class="text-gray-700 dark:text-gray-400 hover:bg-[#f2f2f2] dark:hover:bg-gray-700">
        <!-- Judul -->
        <td class="px-4 py-3 text-xs" x-data="{ expanded: false }">
        <div>
          @if($report->judul)
        @if(strlen($report->judul) > 30) <!-- Ganti 30 dengan jumlah karakter yang diinginkan -->
      <template x-if="!expanded">
      <p class="font-semibold text-xs break-words whitespace-normal">
      {{ Illuminate\Support\Str::limit($report->judul, 30, '...') }}
      <button type="button" x-on:click="expanded = true"
      class="text-blue-600 hover:underline ml-1">Selengkapnya</button>
      </p>
      </template>
      <template x-if="expanded">
      <p class="font-semibold text-xs break-words whitespace-normal">
      {{ $report->judul }}
      <button type="button" x-on:click="expanded = false"
      class="text-blue-600 hover:underline ml-1">Sembunyikan</button>
      </p>
      </template>
    @else
    <p class="font-semibold text-xs break-words whitespace-normal">
    {{ $report->judul }}
    </p>
  @endif
      @else
      <span class="text-gray-500 text-xs">Tidak ada judul</span>
    @endif
        </div>
        </td>

        <!-- Deskripsi dengan toggle inline menggunakan AlpineJS -->
        <td class="px-4 py-3 text-sm" x-data="{ expanded: false }">
        @if($report->deskripsi)
      @if(str_word_count($report->deskripsi) > 5)
      <template x-if="!expanded">
      <p class="text-xs text-gray-600 dark:text-gray-400 break-words">
      {{ \Illuminate\Support\Str::words($report->deskripsi, 5, '...') }}
      <button type="button" x-on:click="expanded = true"
      class="text-blue-600 hover:underline ml-1">Selengkapnya</button>
      </p>
      </template>
      <template x-if="expanded">
      <p class="text-xs text-gray-600 dark:text-gray-400 break-words whitespace-normal">
      {{ $report->deskripsi }}
      <button type="button" x-on:click="expanded = false"
      class="text-blue-600 hover:underline ml-1">Sembunyikan</button>
      </p>
      </template>
    @else
      <p class="text-xs text-gray-600 dark:text-gray-400 break-words">
      {{ $report->deskripsi }}
      </p>
    @endif
    @else
    <span class="text-gray-500 text-xs">Tidak ada deskripsi</span>
  @endif
        </td>

        <!-- File -->
        <td class="px-4 py-3 text-sm">
        @if($report->upload_method === 'upload' && $report->file_path)
      <a href="{{ asset('storage/' . $report->file_path) }}" target="_blank"
        class="text-blue-600 hover:underline">
        Lihat File
      </a>
    @elseif($report->upload_method === 'drive' && $report->link_drive)
    <a href="{{ $report->link_drive }}" target="_blank" class="text-blue-600 hover:underline">
      Lihat File
    </a>
  @else
  <span class="text-gray-500">Tidak tersedia</span>
@endif
        </td>
        <!-- Dilihat -->
        <td class="px-4 py-3 text-sm">{{ $report->views }}</td>
        <!-- Tanggal Upload -->
        <td class="px-4 py-3 text-sm">{{ $report->created_at->format('d/m/Y') }}</td>
        <!-- Aksi -->
        <td class="px-4 py-3 text-sm">
        <div class="flex space-x-2">
          <a href="{{ route('admin.report.edit', $report->id) }}"
          class="px-3 py-1 bg-yellow-500 text-white font-semibold rounded-md shadow hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-300 transition duration-300 text-xs">
          Edit
          </a>
          <form action="{{ route('admin.report.destroy', $report->id) }}" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
          @csrf
          @method('DELETE')
          <button type="submit"
            class="px-3 py-1 bg-red-500 text-white font-semibold rounded-md shadow hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300 transition duration-300 text-xs">
            Delete
          </button>
          </form>
        </div>

        </td>
      </tr>
    @endforeach
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div
    class="flex flex-col sm:flex-row items-center justify-between px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
    <p class="mb-2 sm:mb-0">
      Showing <span class="font-medium">{{ $reports->firstItem() }}</span> -
      <span class="font-medium">{{ $reports->lastItem() }}</span> of
      <span class="font-medium">{{ $reports->total() }}</span> results
    </p>
    <div>
      {{ $reports->links() }}
    </div>
  </div>
</x-admin-layout>