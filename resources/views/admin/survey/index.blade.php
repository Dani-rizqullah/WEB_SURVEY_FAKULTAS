<x-admin-layout>
  <!-- Header: Judul Halaman & Tombol Tambah Data -->
  <div class="flex flex-col md:flex-row items-center justify-between mb-6">
    <h4 class="text-lg font-semibold text-gray-600 dark:text-gray-300">
      Daftar Survei
    </h4>
    <div class="mt-4 md:mt-0">
      <a href="{{ route('admin.survey.create') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-300">
        Tambah Data
      </a>
    </div>
  </div>

  <!-- Table Data -->
  <div class="w-full mb-8 overflow-x-auto rounded-lg shadow-md">
    <table class="min-w-full table-auto whitespace-nowrap tracking-wide">
      <thead>
        <tr
          class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
          <th class="px-4 py-3">Judul</th>
          <th class="px-4 py-3">Deskripsi</th>
          <th class="px-4 py-3">Kategori</th>
          <th class="px-4 py-3">Aksi</th>
          <th class="px-4 py-3">Status</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        @foreach ($surveys as $survey)
      <tr class="text-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900">
        <!-- Judul -->
        <td class="px-4 py-3 text-xs" x-data="{ expanded: false }">
        <div>
          @if($survey->judul)
        @if(strlen($survey->judul) > 30)
      <template x-if="!expanded">
      <p class="font-semibold text-xs break-words whitespace-normal">
      {{ Illuminate\Support\Str::limit($survey->judul, 30, '...') }}
      <button type="button" x-on:click="expanded = true"
      class="text-blue-600 hover:underline ml-1">Selengkapnya</button>
      </p>
      </template>
      <template x-if="expanded">
      <p class="font-semibold text-xs break-words whitespace-normal">
      {{ $survey->judul }}
      <button type="button" x-on:click="expanded = false"
      class="text-blue-600 hover:underline ml-1">Sembunyikan</button>
      </p>
      </template>
    @else
    <p class="font-semibold text-xs break-words whitespace-normal">
    {{ $survey->judul }}
    </p>
  @endif
      @else
      <span class="text-gray-500 text-xs">Tidak ada judul</span>
    @endif
        </div>
        </td>
        <!-- Deskripsi dengan toggle inline menggunakan AlpineJS -->
        <td class="px-4 py-3 text-sm" x-data="{ expanded: false }">
        @if($survey->deskripsi)
      @if(strlen($survey->deskripsi) > 50)
      <template x-if="!expanded">
      <p class="text-xs text-gray-600 dark:text-gray-400 break-words">
      {{ substr($survey->deskripsi, 0, 50) }}...
      <button type="button" x-on:click="expanded = true"
      class="text-blue-600 hover:underline ml-1">Selengkapnya</button>
      </p>
      </template>
      <template x-if="expanded">
      <p class="text-xs text-gray-600 dark:text-gray-400 break-words whitespace-normal">
      {{ $survey->deskripsi }}
      <button type="button" x-on:click="expanded = false"
      class="text-blue-600 hover:underline ml-1">Sembunyikan</button>
      </p>
      </template>
    @else
      <p class="text-xs text-gray-600 dark:text-gray-400 break-words">
      {{ $survey->deskripsi }}
      </p>
    @endif
    @else
    <span class="text-gray-500 text-xs">Tidak ada deskripsi</span>
  @endif
        </td>
        <!-- Kategori -->
        <td class="px-4 py-3 text-sm">
        {{ $survey->kategori }} <!-- Langsung menampilkan nilai kategori -->
        </td>
        <!-- Aksi -->
        <td class="px-4 py-3 text-sm">
        <div class="flex space-x-2">
          <!-- Tombol Lihat -->
          <a href="{{ $survey->link_google_form }}"
          class="px-4 py-2 bg-blue-500 text-white font-semibold rounded-md shadow hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300 transition duration-300 ease-in-out"
          target="_blank">
          Lihat
          </a>
          <!-- Tombol Edit -->
          <a href="{{ route('admin.survey.edit', $survey->id) }}"
          class="px-4 py-2 bg-yellow-500 text-white font-semibold rounded-md shadow hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-300 transition duration-300 ease-in-out">
          Edit
          </a>
          <!-- Tombol Delete -->
          <form action="{{ route('admin.survey.destroy', $survey->id) }}" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus survei ini?');">
          @csrf
          @method('DELETE')
          <button type="submit"
            class="px-4 py-2 bg-red-500 text-white font-semibold rounded-md shadow hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300 transition duration-300 ease-in-out">
            Delete
          </button>
          </form>
        </div>
        </td>
        <!-- Status -->
        <td class="px-4 py-3 text-xs">
        @if ($survey->status === 'OnGoing')
      <span
        class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
        OnGoing
      </span>
    @elseif ($survey->status === 'Done')
    <span
      class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:text-white dark:bg-orange-600">
      Done
    </span>
  @elseif ($survey->status === 'Expired')
  <span
    class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100">
    Expired
  </span>
@endif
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
      Showing <span class="font-medium">{{ $surveys->firstItem() }}</span> -
      <span class="font-medium">{{ $surveys->lastItem() }}</span> of
      <span class="font-medium">{{ $surveys->total() }}</span> results
    </p>
    <div>
      {{ $surveys->links() }}
    </div>
  </div>
</x-admin-layout>