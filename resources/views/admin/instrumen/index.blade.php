<x-admin-layout>
  <div class="flex flex-col md:flex-row items-center justify-between mb-6">
    <h4 class="text-lg font-semibold text-gray-600 dark:text-gray-300">
      Daftar Instrumen
    </h4>
    <div class="mt-4 md:mt-0">
      <a href="{{ route('admin.instrumen.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-300">
        Tambah Instrumen
      </a>
    </div>
  </div>

  <!-- Table Data -->
  <div class="w-full mb-8 overflow-hidden rounded-lg shadow-md">
    <div class="w-full overflow-x-auto">
      <table class="min-w-full whitespace-no-wrap">
        <thead>
          <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
            <th class="px-4 py-3">Judul</th>
            <th class="px-4 py-3">Survey</th>
            <th class="px-4 py-3">File / Link</th>
            <th class="px-4 py-3">Dilihat</th>
            <th class="px-4 py-3">Tanggal Upload</th>
            <th class="px-4 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
          @foreach ($instrumens as $instrumen)
            <tr class="text-gray-700 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-4 py-3" x-data="{ expanded: false }">
                <div>
                  @if($instrumen->judul)
                    @if(strlen($instrumen->judul) > 30)
                      <template x-if="!expanded">
                        <p class="font-semibold text-xs break-words whitespace-normal">
                          {{ Illuminate\Support\Str::limit($instrumen->judul, 30, '...') }}
                          <button type="button" x-on:click="expanded = true" class="text-blue-600 hover:underline ml-1">Selengkapnya</button>
                        </p>
                      </template>
                      <template x-if="expanded">
                        <p class="font-semibold text-xs break-words whitespace-normal">
                          {{ $instrumen->judul }}
                          <button type="button" x-on:click="expanded = false" class="text-blue-600 hover:underline ml-1">Sembunyikan</button>
                        </p>
                      </template>
                    @else
                      <p class="font-semibold text-xs break-words whitespace-normal">
                        {{ $instrumen->judul }}
                      </p>
                    @endif
                  @else
                    <span class="text-gray-500 text-xs">Tidak ada judul</span>
                  @endif
                </div>
              </td>
              <td class="px-4 py-3 text-sm">
                @if($instrumen->survey)
                  <div x-data="{ expanded: false }">
                    @if(strlen($instrumen->survey->judul) > 30)
                      <template x-if="!expanded">
                        <p class="font-semibold text-xs break-words whitespace-normal">
                          {{ Illuminate\Support\Str::limit($instrumen->survey->judul, 30, '...') }}
                          <button type="button" x-on:click="expanded = true" class="text-blue-600 hover:underline ml-1">Selengkapnya</button>
                        </p>
                      </template>
                      <template x-if="expanded">
                        <p class="font-semibold text-xs break-words whitespace-normal">
                          {{ $instrumen->survey->judul }}
                          <button type="button" x-on:click="expanded = false" class="text-blue-600 hover:underline ml-1">Sembunyikan</button>
                        </p>
                      </template>
                    @else
                      <p class="font-semibold text-xs break-words whitespace-normal">
                        {{ $instrumen->survey->judul }}
                      </p>
                    @endif
                    <p class="text-gray-500">{{ $instrumen->survey->kategori }}</p>
                  </div>
                @else
                  <span class ="text-gray-500">Tidak ada survey</span>
                @endif
              </td>
              <td class="px-4 py-3 text-sm">
                @if($instrumen->upload_method === 'upload' && $instrumen->file_path)
                  <a href="{{ asset('storage/' . $instrumen->file_path) }}" target="_blank" class="text-blue-600 hover:underline">
                    Lihat File
                  </a>
                @elseif($instrumen->upload_method === 'drive' && $instrumen->link_drive)
                  <a href="{{ $instrumen->link_drive }}" target="_blank" class="text-blue-600 hover:underline">
                    Lihat Link
                  </a>
                @else
                  <span class="text-gray-500">Tidak tersedia</span>
                @endif
              </td>
              <td class="px-4 py-3 text-sm">
                {{ $instrumen->views }}
              </td>
              <td class="px-4 py-3 text-sm">
                {{ $instrumen->created_at->format('d/m/Y') }}
              </td>
              <td class="px-4 py-3 text-sm">
                <div class="flex space-x-2">
                  <a href="{{ route('admin.instrumen.edit', $instrumen->id) }}"
                     class="px-4 py-2 bg-yellow-500 text-white font-semibold rounded-md shadow hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-300 transition duration-300 ease-in-out">
                    Edit
                  </a>
                  <form action="{{ route('admin.instrumen.destroy', $instrumen->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus instrumen ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white font-semibold rounded-md shadow hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300 transition duration-300 ease-in-out">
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
    <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800 sm:grid-cols-9">
      <span class="flex items-center col-span-3">
        Showing {{ $instrumens->firstItem() }}-{{ $instrumens->lastItem() }} of {{ $instrumens->total() }}
      </span>
      <span class="col-span-2"></span>
      <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
        {{ $instrumens->links() }}
      </span>
    </div>
  </div>
</x-admin-layout>