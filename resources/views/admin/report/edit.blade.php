<!-- resources/views/admin/report/edit.blade.php -->
<x-admin-layout>
  <div class="max-w-xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md mt-8 mb-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-200">Edit Laporan</h2>

    <form action="{{ route('admin.report.update', $report->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')

      <!-- Judul Laporan dengan style mirip form pencarian -->
      <div class="mb-4">
        <label for="judul" class="block text-gray-700 dark:text-gray-300 mb-1">Judul Laporan</label>
        <div class="relative">
          <input 
            type="text" 
            name="judul" 
            id="judul" 
            value="{{ old('judul', $report->judul) }}"
            placeholder="Masukkan judul laporan"
            class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
            required>
        </div>
      </div>

      <!-- Deskripsi Laporan -->
      <div class="mb-4">
        <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 mb-1">Deskripsi (Opsional)</label>
        <textarea 
          name="deskripsi" 
          id="deskripsi" 
          rows="4" 
          placeholder="Tulis deskripsi laporan jika diperlukan"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:bg-gray-700 dark:text-gray-200 focus:bg-white focus:border-blue-300 focus:outline-none focus:shadow-outline-purple form-textarea"
        >{{ old('deskripsi', $report->deskripsi) }}</textarea>
      </div>

      <div class="mb-4">
        <label for="kategori" class="block text-gray-700 dark:text-gray-300 mb-1">Kategori Laporan</label>
        <div class="relative">
          <select name="kategori" id="kategori" class="w-full pl-4 pr-2 text-sm text-gray-700 bg-gray-100 border border-gray-300 rounded-md dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300">
            <option value="survey" {{ old('kategori', $report->kategori) == 'survey' ? 'selected' : '' }}>Survey</option>
            <option value="Monev" {{ old('kategori', $report->kategori) == 'Monev' ? 'selected' : '' }}>Monev</option>
            <option value="Akreditasi" {{ old('kategori', $report->kategori) == 'Akreditasi' ? 'selected' : '' }}>Akreditasi</option>
          </select>
        </div>
      </div>

      <!-- Metode Upload -->
      <div class="mb-4">
        <span class="block text-gray-700 dark:text-gray-300 mb-1">Metode Upload</span>
        <div class="mt-2">
          <label class="inline-flex items-center">
            <input 
              type="radio" 
              name="upload_method" 
              value="upload" 
              class="form-radio text-blue-600"
              {{ old('upload_method', $report->upload_method) === 'upload' ? 'checked' : '' }}>
            <span class="ml-2 text-gray-700 dark:text-gray-300">Upload File Langsung</span>
          </label>
          <label class="inline-flex items-center ml-6">
            <input 
              type="radio" 
              name="upload_method" 
              value="drive" 
              class="form-radio text-blue-600"
              {{ old('upload_method', $report->upload_method) === 'drive' ? 'checked' : '' }}>
            <span class="ml-2 text-gray-700 dark:text-gray-300">Gunakan Link Drive</span>
          </label>
        </div>
      </div>

      <!-- Section: Upload File (tampil jika metode adalah upload) -->
      <div id="uploadFileSection" class="mb-4 {{ old('upload_method', $report->upload_method) === 'upload' ? '' : 'hidden' }}">
        <label for="file" class="block text-gray-700 dark:text-gray-300 mb-1">Pilih File (Kosongkan jika tidak diubah)</label>
        <input 
          type="file" 
          name="file" 
          id="file" 
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md focus:outline-none focus:ring focus:border-blue-300 form-input">
          @if ($report->file_path)
          <p class="mt-2 text-xs text-gray-500">File saat ini: <a href="{{ asset('storage/' . $report->file_path) }}" target="_blank" class="underline text-blue-600">Lihat File</a></p>
        @endif
      </div>

      <!-- Section: Gunakan Link Drive (tampil jika metode adalah drive) -->
      <div id="driveLinkSection" class="mb-4 {{ old('upload_method', $report->upload_method) === 'drive' ? '' : 'hidden' }}">
        <label for="link_drive" class="block text-gray-700 dark:text-gray-300 mb-1">Link Drive</label>
        <input 
          type="url" 
          name="link_drive" 
          id="link_drive" 
          value="{{ old('link_drive', $report->link_drive) }}"
          placeholder="Masukkan link drive"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md focus:outline-none focus:ring focus:border-blue-300 form-input">
      </div>

      <!-- Tombol Submit -->
      <div class="flex justify-end">
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
          Perbarui Laporan
        </button>
      </div>
    </form>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const uploadMethodRadios = document.getElementsByName('upload_method');
      const uploadFileSection = document.getElementById('uploadFileSection');
      const driveLinkSection = document.getElementById('driveLinkSection');

      Array.from(uploadMethodRadios).forEach(radio => {
        radio.addEventListener('change', function () {
          if (this.value === 'upload') {
            uploadFileSection.classList.remove('hidden');
            driveLinkSection.classList.add('hidden');
          } else {
            uploadFileSection.classList.add('hidden');
            driveLinkSection.classList.remove('hidden');
          }
        });
      });
    });
  </script>
</x-admin-layout>
