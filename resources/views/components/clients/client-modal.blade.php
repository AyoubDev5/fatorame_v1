  <!-- Add/Edit Modal -->
  <div x-show="modalOpen"
      x-cloak
      @keydown.escape.window="closeModal()"
      class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
          <!-- Backdrop -->
          <div x-show="modalOpen"
              x-transition:enter="ease-out duration-300"
              x-transition:enter-start="opacity-0"
              x-transition:enter-end="opacity-100"
              x-transition:leave="ease-in duration-200"
              x-transition:leave-start="opacity-100"
              x-transition:leave-end="opacity-0"
              @click="closeModal()"
              class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>

          <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

          <!-- Modal Content -->
          <div x-show="modalOpen"
              x-transition:enter="ease-out duration-300"
              x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
              x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
              x-transition:leave="ease-in duration-200"
              x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
              x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
              class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">

              <form :action="modalMode === 'create' ? '{{ route('clients.store') }}' : '{{ url('clients') }}/' + editingClient.id"
                  method="POST"
                  id="clientForm">
                  @csrf
                  <input type="hidden" name="_method" :value="modalMode === 'edit' ? 'PUT' : 'POST'">

                  <div class="bg-white px-6 pt-6 pb-4">
                      <div class="flex items-center justify-between mb-4">
                          <h3 class="text-xl font-bold text-gray-900" x-text="modalMode === 'create' ? 'Add New Client' : 'Edit Client'"></h3>
                          <button @click="closeModal()"
                              type="button"
                              class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                              </svg>
                          </button>
                      </div>

                      <div class="space-y-4">
                          <!-- Full Name -->
                          <div>
                              <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                  Full Name <span class="text-red-500">*</span>
                              </label>
                              <input type="text"
                                  name="name"
                                  id="name"
                                  required
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror"
                                  placeholder="John Doe"
                                  value="{{ old('name') }}">
                              @error('name')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>

                          <!-- Email Address -->
                          <div>
                              <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                  Email Address <span class="text-red-500">*</span>
                              </label>
                              <input type="email"
                                  name="email"
                                  id="email"
                                  required
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('email') border-red-500 @enderror"
                                  placeholder="john@example.com"
                                  value="{{ old('email') }}">
                              @error('email')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>

                          <!-- Phone Number -->
                          <div>
                              <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                  Phone Number <span class="text-red-500">*</span>
                              </label>
                              <input type="tel"
                                  name="phone"
                                  id="phone"
                                  required
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('phone') border-red-500 @enderror"
                                  placeholder="+1 (555) 000-0000"
                                  value="{{ old('phone') }}">
                              @error('phone')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>

                          <!-- Company Name -->
                          <div>
                              <label for="company" class="block text-sm font-medium text-gray-700 mb-1">
                                  Company Name
                              </label>
                              <input type="text"
                                  name="company"
                                  id="company"
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('company') border-red-500 @enderror"
                                  placeholder="Acme Inc."
                                  value="{{ old('company') }}">
                              @error('company')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>

                          <!-- Address -->
                          <div>
                              <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                                  Address
                              </label>
                              <textarea name="address"
                                  id="address"
                                  rows="3"
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('address') border-red-500 @enderror"
                                  placeholder="123 Main St, City, Country">{{ old('address') }}</textarea>
                              @error('address')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>

                          <!-- Status -->
                          <div>
                              <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                  Status <span class="text-red-500">*</span>
                              </label>
                              <select name="status"
                                  id="status"
                                  required
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('status') border-red-500 @enderror">
                                  <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                  <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                              </select>
                              @error('status')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>

                          <!-- Notes -->
                          <div>
                              <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                  Notes
                              </label>
                              <textarea name="notes"
                                  id="notes"
                                  rows="3"
                                  class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('notes') border-red-500 @enderror"
                                  placeholder="Additional notes about the client...">{{ old('notes') }}</textarea>
                              @error('notes')
                              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                              @enderror
                          </div>
                      </div>
                  </div>

                  <!-- Modal Footer -->
                  <div class="bg-gray-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                      <button @click="closeModal()"
                          type="button"
                          class="w-full sm:w-auto px-4 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">
                          Cancel
                      </button>
                      <button type="submit"
                          class="w-full sm:w-auto px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-sm font-medium rounded-lg shadow-sm hover:shadow-md transition-all">
                          <span x-text="modalMode === 'create' ? 'Create Client' : 'Update Client'"></span>
                      </button>
                  </div>
              </form>
          </div>
      </div>
  </div>