<x-layout>
    <title>Plant</title>

    <x-icon.shape-plant />

    <div class="bg-gradient-to-b from-[#fff] from-[2rem] via-[#1B6A2B] via-[20rem] to-[#C8CDC9] pb-10">
        <main class="p-4 pt-5 pb-20 min-h-screen">
            <h1 class="text-3xl text-center font-bold underline border-lime-950 mb-6">
                Plant Education
            </h1>
            <p class="font-bold pt-1 pb-2 pl-2">
                Semua Tanaman ({{ $totaldata }})
            </p>
            <div class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4 z-10">
                @foreach ($tanaman as $plant)
                    <div class="bg-[#ffffff] rounded-lg p-2 md:h-64">
                        {{-- verified --}}
                        <p class="absolute px-1">
                            ✅
                        </p>

                        {{-- image tanaman asset --}}
                        {{-- <img src="{{ asset('image/GambarTanaman/' . $plant->gambar) }}"
                            class="w-full h-36 px-24 py-1 md:h-36 md:w-full md:px-16 bg-red-500 rounded"
                            alt="{{ $plant->namatanaman }}"> --}}

                        {{-- image tanaman url --}}
                        <img src="{{ $plant->gambar }}"
                            class="w-full h-36 px-24 py-1 md:h-36 md:w-full md:px-16 bg-red-500 rounded"
                            alt="{{ $plant->namatanaman }}">

                        {{-- nama tanaman --}}
                        <p class="text-center font-bold mt-1">
                            {{ $plant->namatanaman }}
                        </p>

                        {{-- nama latin --}}
                        <p class="text-center font-medium text-sm">
                            ({{ $plant->namalatin }})
                        </p>

                        {{-- tombol baca --}}
                        <div class="text-center mt-3">
                            <a href="{{ $plant->id }}"
                                class="bg-[#1B6A2B] text-white px-7 py-0.5 rounded-xl hover:text-[#F1D0B6] hover:text-lg hover:font-medium hover:px-10">
                                Baca
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
            <div class="paginate m-auto mt-10">
                {{-- paginate --}}
                {{ $tanaman->links() }}
            </div>
        </main>
    </div>

    <x-icon.blog-plant />

</x-layout>
