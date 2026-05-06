<x-admin-layout>
  <div class="max-w-xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md my-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-200">Edit Survei</h2>

    <form action="{{ route('admin.survey.update', $survey->id) }}" method="POST">
      @csrf
      @method('PATCH')

      <!-- Judul Survei -->
      <div class="mb-4">
        <label for="judul" class="block text-gray-700 dark:text-gray-300 mb-2">Judul Survei</label>
        <input 
          type="text" 
          name="judul" 
          id="judul" 
          value="{{ old('judul', $survey->judul) }}"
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
                      {{ old('kategori', $survey->kategori) == 'Mahasiswa' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Mahasiswa</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Dosen" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori', $survey->kategori) == 'Dosen' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Dosen</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Staf" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori', $survey->kategori) == 'Staf' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Staf</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Alumni" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori', $survey->kategori) == 'Alumni' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Alumni</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Stakeholder" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori', $survey->kategori) == 'Stakeholder' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Stakeholder</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Mitra Kerjasama" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori', $survey->kategori) == 'Mitra Kerjasama' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Mitra Kerjasama</span>
              </label>
              <label class="flex items-center">
                  <input 
                      type="radio" 
                      name="kategori" 
                      value="Pakar/Ahli" 
                      class="form-radio text-blue-600" 
                      {{ old('kategori', $survey->kategori) == 'Pakar/Ahli' ? 'checked' : '' }}>
                  <span class="ml-2 text-gray-700 dark:text-gray-300">Pakar/Ahli</span>
              </label>
          </div>
      </div>

      <!-- Deskripsi Survei -->
      <div class="mb-4">
        <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 mb-1">Deskripsi (Opsional)</label>
        <textarea 
          name="deskripsi" 
          id="deskripsi" 
          rows="4" 
          placeholder="Tulis deskripsi survei jika diperlukan"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:bg-gray-700 dark:text-gray-200 focus:bg-white focus:border-blue-300 focus:outline-none focus:shadow-outline-purple form-textarea"
        >{{ old('deskripsi', $survey->deskripsi) }}</textarea>
      </div>

      <!-- Link Google Form -->
      <div class="mb-4">
        <label for="link_google_form" class="block text-gray-700 dark:text-gray-300 mb-1">Link Google Form</label>
        <input 
          type="url" 
          name="link_google_form" 
          id="link_google_form" 
          value="{{ old('link_google_form', $survey->link_google_form) }}"
          placeholder="Masukkan link embed Google Form"
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:placeholder-gray-500 focus:bg-white focus:border-purple-300 focus:outline-none focus:shadow-outline-purple form-input"
          required>
      </div>

      <!-- Status Survei -->
      <div class="mb-6">
        <label for="status" class="block text-gray-700 dark:text-gray-300 mb-2">Status</label>
        <select 
          name="status" 
          id="status" 
          class="w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-300 dark:bg-gray-700 dark:text-gray-200"
          required>
          <option value="OnGoing" {{ $survey->status === 'OnGoing' ? 'selected' : '' }}>OnGoing</option>
          <option value="Done" {{ $survey->status === 'Done' ? 'selected' : '' }}>Done</option>
          <option value="Expired" {{ $survey->status === 'Expired' ? 'selected' : '' }}>Expired</option>
        </select>
      </div>

      <!-- Tombol Submit -->
      <div class="flex justify-end">
        <button 
          type="submit" 
          class="px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition duration-300 ">
          Perbarui Survei
        </button>
      </div>
    </form>
  </div>
</x-admin-layout>