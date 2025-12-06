<x-layout>
    <title>
        Home
    </title>

    {{-- Shape Layer Top --}}
    <x-shape.shapeT>
        <h1 class="text-black text-center font-bold text-2xl md:text-4xl lg:text-5xl leading-tight">
            Mari Tingkatkan <span class="text-[#155422]">Pengetahuan</span> Dalam
            <br>
            <span class="text-[#155422]">Menjaga</span>
            Dan <span class="text-[#155422]">Membudidayakan</span>
            <br>
            Tanaman Yang Ada <span class="text-[#155422]">Di Sekitar Kita</span>
        </h1>
    </x-shape.shapeT>

    {{-- Shape 2 --}}
    <x-shape.shapeB>
        {{-- Edukasi --}}
        <h1 class="text-[#F1D0B6] text-center font-bold text-3xl xl:mt-[5rem]">
            Edukasi
        </h1>

        {{-- Konten edukasi --}}
        <div>
            <main class="p-4 h-auto pt-20 text-[18px]">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    @foreach ($tanaman as $tanam)
                        <div class="bg-[#ffffff] rounded-lg p-2 md:h-64">
                            {{-- verified --}}
                            <p class="absolute px-1">
                                ✅
                            </p>

                            {{-- image tanaman --}}
                            <img src="{{ asset('image/GambarTanaman/' . $tanam->gambar) }}"
                                class="w-full h-36 px-24 py-1 md:h-36 md:w-full md:px-16 bg-red-500 rounded"
                                alt="{{ $tanam->namatanaman }}">

                            {{-- nama tanaman --}}
                            <p class="text-center font-medium mt-1">
                                {{ $tanam->namatanaman }}
                            </p>

                            {{-- nama latin --}}
                            <p class="text-center font-medium text-sm">
                                ({{ $tanam->namalatin }})
                            </p>
                        </div>
                    @endforeach
                </div>
            </main>
        </div>

        {{-- selengkapnya --}}
        <div class="text-center text-[18px] font-bold mb-10">
            <a href="/plant" class="text-white bg-[#155422] py-2 px-3 rounded-lg hover:text-xl hover:text-[#F1D0B6]">
                Selengkapnya
            </a>
        </div>
    </x-shape.shapeB>
</x-layout>
