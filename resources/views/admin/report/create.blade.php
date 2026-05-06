<!-- resources/views/admin/report/create.blade.php -->
<x-admin-layout>
  <div class="max-w-xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md mt-8 mb-8">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">Tambah Laporan</h2>
    
    <form action="{{ route('admin.report.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      
      <!-- Judul Laporan -->
      <div class="mb-4">
        <label for="judul" class="block text-gray-700 dark:text-gray-300">Judul Laporan</label>
        <div class="relative">
          <input 
            type="text" 
            name="judul" 
            id="judul" 
            class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input" 
            placeholder="Masukkan judul laporan" 
            required>
          <div class="absolute inset-y-0 left-0 flex items-center pl-2">
          </div>
        </div>
      </div>
      
      <!-- Deskripsi (Opsional) -->
      <div class="mb-4">
        <label for="deskripsi" class="block text-gray-700 dark:text-gray-300">Deskripsi (Opsional)</label>
        <div class="relative">
          <textarea 
            name="deskripsi" 
            id="deskripsi" 
            rows="4" 
            class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-textarea"
            placeholder="Tulis deskripsi laporan jika diperlukan"></textarea>
          <div class="absolute inset-y-0 left-0 flex items-center pl-2">
          </div>
        </div>
      </div>
    

      <!-- Kategori Laporan -->
      <div id="kategoriSection" class="mb-4">
        <label for="kategori" class="block text-gray-700 dark:text-gray-300 mb-1">Kategori Laporan</label>
          <div class="flex space-x-4">
            <label class="flex items-center">
              <input 
                type="radio" 
                name="kategori" 
                value="Survey" 
                class="form-radio text-blue-600" 
                {{ old('kategori') == 'Survey' ? 'checked' : '' }}>
              <span class="ml-2 text-gray-700 dark:text-gray-300">Survey</span>
            </label>
            <label class="flex items-center">
              <input 
                type="radio" 
                name="kategori" 
                value="Monev" 
                class="form-radio text-blue-600" 
                {{ old('kategori') == 'Monev' ? 'checked' : '' }}>
              <span class="ml-2 text-gray-700 dark:text-gray-300">Monev</span>
            </label>
            <label class="flex items-center">
              <input 
                type="radio" 
                name="kategori" 
                value="Akreditasi" 
                class="form-radio text-blue-600" 
                {{ old('kategori') == 'Akreditasi' ? 'checked' : '' }}>
              <span class="ml-2 text-gray-700 dark:text-gray-300">Akreditasi</span>
            </label>
          </div>
      </div>


      <!-- Metode Upload -->
      <div class="mb-4">
        <span class="block text-gray-700 dark:text-gray-300">Metode Upload</span>
        <div class="mt-2">
          <label class="inline-flex items-center">
            <input type="radio" name="upload_method" value="upload" class="form-radio text-blue-600" checked>
            <span class="ml-2 text-gray-700 dark:text-gray-300">Upload File Langsung</span>
          </label>
          <label class="inline-flex items-center ml-6">
            <input type="radio" name="upload_method" value="drive" class="form-radio text-blue-600">
            <span class="ml-2 text-gray-700 dark:text-gray-300">Gunakan Link Drive</span>
          </label>
        </div>
      </div>
      
      <!-- Section: Upload File Langsung -->
      <div id="uploadFileSection" class="mb-4">
        <label for="file" class="block text-gray-700 dark:text-gray-300">Pilih File</label>
        <input 
          type="file" 
          name="file" 
          id="file" 
          class="w-full text-sm text-gray-700 bg-gray-100 border-0 rounded-md focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input">
      </div>
      
      <!-- Section: Gunakan Link Drive -->
      <div id="driveLinkSection" class="mb-4 hidden">
        <label for="link_drive" class="block text-gray-700 dark:text-gray-300">Link Drive</label>
        <div class="relative">
          <input 
            type="url" 
            name="link_drive" 
            id="link_drive" 
            placeholder="Masukkan link drive" 
            class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input">
          <div class="absolute inset-y-0 left-0 flex items-center pl-2">
            <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016.005 4H3.995a2 2 0 00-1.992 1.884zM18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="flex justify-end">
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
          Simpan Laporan
        </button>
      </div>
    </form>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const uploadMethodRadios = document.getElementsByName('upload_method');
      const uploadFileSection = document.getElementById('uploadFileSection');
      const driveLinkSection = document.getElementById('driveLinkSection');

      // Pastikan bahwa NodeList memiliki forEach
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
