<x-app-layout>
    @section('title', 'Role Permission')

    @push('page-css')
    <style></style>
    @endpush

    <!-- Content Start -->
    <div>
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-x-5">
            <div class="xl:col-span-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('role.add.data') }}" method="POST">
                            @csrf
                            <div class="relative xl:w-3/6 mb-6">
                                <label for="role" class="inline-block mb-2 text-base font-medium">Role</label>
                                <input type="text" id="role" name="role" class="form-input w-1/2 border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slat" placeholder="Role name">
                            </div>
                            <div class="flex justify-between items-center mb-4">
                                <h6 class="text-15 font-medium">Permission</h6>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" id="checkAll" class="form-checkbox custom-checkbox border border-2 border-red-400 text-red-500">
                                    <span class="ml-2 text-custom-500"><strong>Check All</strong></span>
                                </label>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full whitespace-nowrap rounded-lg" id="navigationTable">
                                    <thead class="bg-slate-100 dark:bg-zink-600 rounded-lg">
                                        <tr>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="no">Permisson</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-left rtl:text-right" data-sort="create">Create</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Read</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Update</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Delete</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom1</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom2</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom3</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom4</th>
                                            <th class="sort px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 ltr:text-center" data-sort="action">Custom5</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all rounded-lg">
                                        @foreach($data as $item)
                                        <tr>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">{{ $item->name }}
                                                <input type="hidden" name="permissions[{{ $item->name }}][name]" value="{{ $item->name }}">
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_create)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_create]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_read)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_read]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_update)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_update]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_delete)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_delete]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_custom1)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_custom1]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_custom2)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_custom2]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_custom3)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_custom3]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_custom4)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_custom4]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                            <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 id">
                                                @if($item->has_custom5)
                                                <label class="flex justify-center items-center">
                                                    <input type="checkbox" name="permissions[{{ $item->name }}][is_custom5]" value="true" class="form-checkbox">
                                                </label>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="flex justify-end gap-2 mt-5">
                                <a href="{{ route('role.get.data') }}" type="button" class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-2 border-gray-800 hover:bg-red-500 hover:text-white focus:z-10 focus:ring-4 focus:ring-gray-800 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                    Cancel
                                </a>

                                <button type="submit" class="py-2.5 px-5 text-sm font-medium text-white btn bg-custom-800 border-custom-800 hover:text-white hover:bg-custom-700 hover:border-custom-700 focus:text-white focus:bg-custom-700 focus:border-custom-700 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-700 active:border-custom-700 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div><!--end col-->
        </div>
    </div>
    <!-- Content End -->

    @push('page-js')
    <script>

    document.getElementById('checkAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        //ALERT
        const sessionMessages = {
            success: "{{ session('success', '') }}",
            error: "{{ session('errors', '') }}"
        };

        // Periksa apakah ada pesan sukses
        if (sessionMessages.success) {
            toastr.success(sessionMessages.success, 'Success', {
                closeButton: true,
                progressBar: true,
                timeOut: 5000
            });
        }

        // Periksa apakah ada pesan error
        if (sessionMessages.error) {
            toastr.error(sessionMessages.error, 'Error', {
                closeButton: true,
                progressBar: true,
                timeOut: 5000
            });
        }
    </script>
    @endpush
</x-app-layout>