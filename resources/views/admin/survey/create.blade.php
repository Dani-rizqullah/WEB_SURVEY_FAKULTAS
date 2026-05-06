<x-admin-layout>
  <div class="max-w-2xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md mt-8 mb-8">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">Tambah Survei</h2>
    
    <form action="{{ route('admin.survey.store') }}" method="POST">
      @csrf
      
      <!-- Judul Survei -->
      <div class="mb-4">
        <label for="judul" class="block text-gray-700 dark:text-gray-300 mb-2">Judul Survei</label>
        <input 
          type="text" 
          name="judul" 
          id="judul" 
          value="{{ old('judul') }}"
          placeholder="Masukkan judul survei"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
          required>
      </div>
      
      <!-- Kategori Survei -->
      <div id="kategoriSection" class="mb-4">
          <label class="block text-gray-700 dark:text-gray-300 mb-1">Kategori Survei</label>
          <div class="grid grid-cols-2 gap-4">
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Mahasiswa" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Mahasiswa' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Mahasiswa</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Dosen" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Dosen' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Dosen</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Staf" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Staf' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Staf</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Alumni" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Alumni' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Alumni</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Stakeholder" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Stakeholder' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Stakeholder</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Mitra Kerjasama" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Mitra Kerjasama' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Mitra Kerjasama</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Pakar/Ahli" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori') == 'Pakar/Ahli' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Pakar/Ahli</span>
              </label>
          </div>
      </div>
      
      <!-- Deskripsi (Opsional) -->
      <div class="mb-4">
        <label for="deskripsi" class="block text-gray-700 dark:text-gray-300">Deskripsi (Opsional)</label>
        <textarea 
          name="deskripsi" 
          id="deskripsi" 
          rows="4" 
          class="w-full pl-4 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-textarea"
          placeholder="Tulis deskripsi survei jika diperlukan">{{ old('deskripsi') }}</textarea>
      </div>

      <!-- Link Google Form -->
      <div class="mb-4">
        <label for="link_google_form" class="block text-gray-700 dark:text-gray-300 mb-2">Link Google Form</label>
        <input
          type="url"
          name="link_google_form"
          id="link_google_form"
          value="{{ old('link_google_form') }}"
          placeholder="Masukkan link embed Google Form"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
          required>
      </div>
      
      <!-- Status Survei -->
      <div class="mb-6">
        <label for="status" class="block text-gray-700 dark:text-gray-300 mb-2">Status Survei</label>
        <select
          name="status"
          id="status"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200"
          required>
          <option value="OnGoing" {{ old('status') == 'OnGoing' ? 'selected' : '' }}>OnGoing</option>
          <option value="Done" {{ old('status') == 'Done' ? 'selected' : '' }}>Done</option>
          <option value="Expired" {{ old('status') == 'Expired' ? 'selected' : '' }}>Expired</option>
        </select>
      </div>
      
      <!-- Tombol Submit -->
      <div class="flex justify-end">
        <button
          type="submit"
          class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-300 transition duration-300"
        >
          Simpan Survei
        </button>
      </div>
    </form>
  </div>
</x-admin-layout>