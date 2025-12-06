<x-layout>
    <title>Preserve Plant</title>

    <x-icon.shape-plant />

    <div
        class="bg-gradient-to-b from-[#C7DDFF] from-[0.5rem] via-[#1B6A2B] via-[10rem] to-[#C8CDC9] pb-16 lg:pb-28 pt-5">
        <h1 class="text-3xl text-center font-bold underline border-lime-950 mt-8 mb-6">
            Preserve Plant
        </h1>
        <form action="{{ route('form_preserve') }}" enctype="multipart/form-data" method="POST"
            class="relative m-auto rounded-xl p-4 md:w-10/12 bg-inherit border-x-4 border-gray-200 shadow-xl z-10 dark:border-lime-900">
            @csrf
            {{-- verified --}}
            <input type="text" name="color" id="color" value="red" hidden>
            <input type="text" name="verif" id="verif" value="Belum Terverifikasi" hidden>

            {{-- nama lengkap --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="penulis" id="penulis"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Nama Lengkap Anda
                </label>
            </div>

            {{-- email --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="email" name="emailpenulis" id="emailpenulis"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Email Anda
                </label>
            </div>

            {{-- no.wa atau kontak --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="number" name="kontakpenulis" id="kontakpenulis" maxlength="12" pattern="[0-9]{12}"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    No WhatsApp atau Kontak
                </label>
            </div>

            {{-- nama tanaman --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="namatanaman" id="namatanaman"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Nama Tanaman
                </label>
            </div>

            {{-- nama latin tanaman --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="namalatin" id="namalatin"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Nama Latin Tanaman
                </label>
            </div>

            {{-- gambar tanaman --}}
            <div class="relative z-0 w-full mb-5 mt-10 pl-3 group">
                <input type="file" name="gambar" id="gambar"
                    accept="image/png, image/jpg, image/jpeg, image/heic"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent appearance-none dark:text-white dark:focus:border-blue-500 focus:outline-none focus:ring-0 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Gambar Tanaman
                </label>
            </div>

            {{-- klasifikasi --}}
            <div class="relative z-0 w-full mb-5 group">
                <select id="underline_select" name="klasifikasi" id="klasifikasi"
                    class="block pl-3 text-sm py-2.5 px-0 dark:text-[#F1D0B6] w-full text-sm text-black bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-[#F1D0B6] dark:border-green-800 dark:focus:border-lime-950 dark:border-green-800 focus:outline-none focus:ring-0 focus:border-lime-950 peer">
                    <option selected class="italic dark:bg-black">Klasifikasi Tanaman</option>
                    <option value="Tanaman Dilindungi" class="dark:bg-black"> • Tanaman
                        Dilindungi</option>
                    <option value="Tanaman Tidak Dilindungi" class="dark:bg-black"> • Tanaman Tidak Dilindungi
                    </option>
                    <option value="Tanaman Punah" class="dark:bg-black"> • Tanaman Punah</option>
                </select>
            </div>

            {{-- kategori --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="kategori" id="kategori"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Kategori Tanaman
                    <span class="opacity-75 text-[10px] text-gray-200 italic">(Obat, Beracun, Langka, Hias, Pangan,
                        other)</span>
                </label>
            </div>

            {{-- lokasi tanaman hidup --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="habitat" id="habitat"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Jenis Habitat Tanaman Hidup
                </label>
            </div>

            {{-- lokasi tanman berasal --}}
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="lokasi" id="lokasi"
                    class="block py-2.5 px-0 w-full text-sm text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer"
                    placeholder=" " required />
                <label for="#"
                    class="pl-3 peer-focus:font-medium absolute text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-[#F1D0B6] peer-focus:dark:text-[#F1D0B6] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                    Lokasi Tanaman Ditemukan
                </label>
            </div>

            {{-- deskripsi --}}
            {{-- heereee textareaa tooll deskripsi --}}
            <label for="description"
                class="pl-3 pb-2 border-b-2 border-gray-300 peer-focus:font-medium text-sm text-black dark:text-[#F1D0B6] duration-300 transform -translate-y-6 scale-100 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-lime-950 peer-focus:dark:text-lime-950 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                Deskripsi Tanaman :
            </label>
            <div class="relative z-0 w-full mb-5 group border-2 rounded border-gray-300">
                <textarea name="description" id="description"
                    class="description block py-2.5 px-0 w-full text-sm text-black bg-transparent border-2 border-gray-300 appearance-none dark:text-[#F1D0B6] dark:border-green-800 dark:focus:border-lime-950 focus:outline-none focus:ring-0 focus:border-lime-950 peer">
                </textarea>
            </div>

            {{-- button --}}
            <div class="text-center">
                <button type="submit"
                    class="button px-3 py-1 mr-2 bg-lime-700 text-white rounded-xl hover:bg-lime-900 hover:font-medium">Simpan</button>

                <button type="reset"
                    class="button px-3 py-1 bg-red-700 text-white rounded-xl hover:bg-red-900 hover:font-medium">Reset</button>
            </div>
        </form>
    </div>

    <x-icon.blog-plant />
</x-layout>
