<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">

            <!-- @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-500">
                {{ session('success') }}
            </div>
            @elseif(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-500">
                {{ session('error') }}
            </div>
            @endif -->

            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari produk..." class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit" class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">Cari</button>
                
                @if(request('search') || request('sort_by'))
                    <a href="{{ route('product-index') }}" class="ml-2 rounded-lg bg-gray-500 px-4 py-2 text-white shadow-lg hover:bg-gray-600">Reset</a>
                @endif
            </form>

            <a href="{{ route('product-create')}}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg 
                    hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Add product data
                </button>
            </a>

            <a href="{{ route('product-export-excel')}}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg 
                    hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export Excel
                </button>
            </a>

            <a href="{{ route('product-export-pdf')}}">
                <button
                    class="px-6 py-4 text-white bg-red-500 border border-red-500 rounded-lg shadow-lg 
                    hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                    Export PDF
                </button>
            </a>

            <a href="{{ route('product-export-jpg')}}">
                <button
                    class="px-6 py-4 text-white bg-blue-500 border border-blue-500 rounded-lg shadow-lg 
                    hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Export JPG
                </button>
            </a>

            <table class="min-w-full border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <!-- ID Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>ID</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'id', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'id' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'id', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'id' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <!-- Product Name Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>Product Name</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'product_name', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'product_name' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'product_name', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'product_name' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <!-- Unit Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>Unit</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'unit', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'unit' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'unit', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'unit' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <!-- Type Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>Type</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'type', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'type' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'type', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'type' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <!-- Information Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>Information</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'information', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'information' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'information', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'information' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <!-- Qty Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>Qty</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'qty', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'qty' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'qty', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'qty' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <!-- Producer Column -->
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <div class="flex items-center gap-2">
                                <span>Producer</span>
                                <div class="flex flex-col">
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'producer', 'sort_order' => 'asc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'producer' && request('sort_order') == 'asc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('product-index', array_merge(request()->except('sort_by', 'sort_order'), ['sort_by' => 'producer', 'sort_order' => 'desc'])) }}" 
                                       class="transition-colors {{ request('sort_by') == 'producer' && request('sort_order') == 'desc' ? 'text-green-600' : 'text-gray-300 hover:text-gray-500' }}">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr class="bg-white">
                            <td class="px-4 py-2 border border-gray-200">{{$item->id }}</td>
                            <td class="px-4 py-2 border border-gray-200 hover:text-blue-500 hover:underline">
                                <a href="{{route('product-detail', $item->id) }}">
                                    {{ $item->product_name }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{$item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-edit', $item->id) }}"
                                    class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                <button class="px-2 text-red-600 hover:text-red-800"
                                    onclick="confirmDelete(`{{ route('product-deleted',$item->id) }}`)">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <p class="mb-4 text-center text-2xl font-bold text-red-600">No Products found</p>
                    @endforelse
                </tbody>
            </table>
            {{-- Pagination --}}
            <div class="mt-4">
                <!-- {{ $data->links() }} -->
                {{ $data->appends(['search' => request('search'), 'sort_by' => request('sort_by'), 'sort_order' => request('sort_order')])->links() }}
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini ? ')) {
                // Jika user mengonfirmasi, kita dapat membuat form dan mengirimkan permintaan delete
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                // Tambahkan CSRF token
                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                // Tambahkan method spoofing untuk DELETE (karena HTML form hanya mendukung GET dan POST)
                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                // Tambahkan form ke body dan submit
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                confirmButtonColor: '#16a34a'
            })
        </script>
    @elseif (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
                confirmButtonColor: '#dc2626'
            })
        </script>
    @endif
</x-app-layout>