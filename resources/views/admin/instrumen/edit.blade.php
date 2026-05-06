<x-admin-layout>
  <div class="max-w-xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md my-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-200">Edit Instrumen</h2>
    
    <form action="{{ route('admin.instrumen.update', $instrumen->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      
      <!-- Pilih Kategori Survey -->
      <div class="mb-4">
        <label for="kategori" class="block text-gray-700 dark:text-gray-300 mb-2">Pilih Kategori Survey</label>
        <select name="kategori" id="kategori" class="w-full px-4 py-2 text-sm text-gray-700 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200" required>
          <option value="">Pilih Kategori</option>
          @foreach($categories as $category)
            <option value="{{ $category }}" {{ $category == old('kategori', $instrumen->survey->kategori) ? 'selected' : '' }}>{{ $category }}</option>
          @endforeach
        </select>
      </div>

      <!-- Pilih Survey -->
      <div class="mb-4">
        <label for="survey_id" class="block text-gray-700 dark:text-gray-300 mb-2">Pilih Survey</label>
        <select name="survey_id" id="survey_id" class="w-full px-4 py-2 text-sm text-gray-700 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200" required>
          <option value="">Pilih Survey</option>
          @foreach($surveys as $survey)
            <option class="survey-option" data-kategori="{{ $survey->kategori }}" value="{{ $survey->id }}" {{ $survey->id == $instrumen->survey_id ? 'selected' : '' }}>
              {{ $survey->judul }} ({{ $survey->kategori }})
            </option>
          @endforeach
        </select>
      </div>

      <!-- Judul Instrumen -->
      <div class="mb-4">
        <label for="judul" class="block text-gray-700 dark:text-gray-300 mb-2">Judul Instrumen</label>
        <input
          type="text"
          name="judul"
          id="judul"
          value="{{ old('judul', $instrumen->judul) }}"
          placeholder="Masukkan judul instrumen"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200"
          required
        >
      </div>
      
      <!-- Deskripsi Instrumen (Opsional) -->
      <div class="mb-4">
        <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 mb-2">Deskripsi (Opsional)</label>
        <textarea
          name="deskripsi"
          id="deskripsi"
          rows="4"
          placeholder="Tulis deskripsi instrumen jika diperlukan"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200"
        >{{ old('deskripsi', $instrumen->deskripsi) }}</textarea>
      </div>
      
      <!-- Metode Upload -->
      <div class="mb-4">
        <span class="block text-gray-700 dark:text-gray-300 mb-2">Metode Upload</span>
        <div class ="mt-2 flex space-x-6">
          <label class="inline-flex items-center">
            <input
              type="radio"
              name="upload_method"
              value="upload"
              class="form-radio text-blue-600 dark:text-blue-400"
              {{ old('upload_method', $instrumen->upload_method) === 'upload' ? 'checked' : '' }}
            >
            <span class="ml-2 text-gray-700 dark:text-gray-300">Upload File Langsung</span>
          </label>
          <label class="inline-flex items-center">
            <input
              type="radio"
              name="upload_method"
              value="drive"
              class="form-radio text-blue-600 dark:text-blue-400"
              {{ old('upload_method', $instrumen->upload_method) === 'drive' ? 'checked' : '' }}
            >
            <span class="ml-2 text-gray-700 dark:text-gray-300">Gunakan Link Drive</span>
          </label>
        </div>
      </div>
      
      <!-- Bagian Upload File -->
      <div id="uploadFileSection" class="mb-4 {{ old('upload_method', $instrumen->upload_method) === 'upload' ? '' : 'hidden' }}">
        <label for="file" class="block text-gray-700 dark:text-gray-300 mb-2">Pilih File (Kosongkan jika tidak diubah)</label>
        <input
          type="file"
          name="file"
          id="file"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200"
        >
        @if ($instrumen->file_path)
          <p class="mt-2 text-xs text-gray-500">File saat ini: <a href="{{ asset('storage/' . $instrumen->file_path) }}" target="_blank" class="underline text-blue-600">Lihat File</a></p>
        @endif
      </div>
      
      <!-- Bagian Link Drive -->
      <div id="driveLinkSection" class="mb-4 {{ old('upload_method', $instrumen->upload_method) === 'drive' ? '' : 'hidden' }}">
        <label for="link_drive" class="block text-gray-700 dark:text-gray-300 mb-2">Link Drive</label>
        <input
          type="url"
          name="link_drive"
          id="link_drive"
          value="{{ old('link_drive', $instrumen->link_drive) }}"
          placeholder="Masukkan link drive"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200"
        >
      </div>
      
      <div class="flex justify-end">
        <button
          type="submit"
          class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-300 transition duration-300"
        >
          Perbarui Instrumen
        </button>
      </div>
    </form>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const uploadMethodRadios = document.getElementsByName('upload_method');
      const uploadFileSection = document.getElementById('uploadFileSection');
      const driveLinkSection = document.getElementById('driveLinkSection');
      const kategoriSelect = document.getElementById('kategori');
      const surveySelect = document.getElementById('survey_id');

      // Event listener untuk metode upload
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

      // Event listener untuk kategori
      kategoriSelect.addEventListener('change', function () {
        const selectedCategory = this.value;
        const surveyOptions = surveySelect.querySelectorAll('.survey-option');

        // Reset survey selection
        surveySelect.value = ''; // Reset survey selection

        surveyOptions.forEach(option => {
          if (option.getAttribute('data-kategori') === selectedCategory || selectedCategory === '') {
            option.style.display = 'block';
          } else {
            option.style.display = 'none';
          }
        });
      });

      // Trigger event change untuk menampilkan survei yang sesuai saat halaman dimuat
      kategoriSelect.dispatchEvent(new Event('change'));
    });
</script>
</x-admin-layout>