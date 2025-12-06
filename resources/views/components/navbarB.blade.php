<nav class="bg-[#C7DDFF] border-gray-200 dark:bg-lime-900">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="/home" class="flex ml-5 items-center space-x-3 rtl:space-x-reverse">
            <img class="h-14 w-auto" src="{{ asset('image/img/Logo_ThePlants.png') }}" alt="The Plants Logo">
            <p class="text-lime-900 text-3xl font-bold dark:text-white md:text-4xl">
                THE PLANTS
            </p>
        </a>
        <button data-collapse-toggle="navbar-default" type="button"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
            aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M1 1h15M1 7h15M1 13h15" />
            </svg>
        </button>
        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
            <ul
                class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-transparent md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 dark:border-gray-700">
                <li>
                    <a href="/home"
                        class="text-white hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold md:text-lime-900 dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        HOME
                    </a>
                </li>
                <li>
                    <a href=""
                        class="text-white hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold md:text-lime-900 dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        PLANT
                    </a>
                </li>
                <li>
                    <a href="/preserve-plant"
                        class="text-white hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold md:text-lime-900 dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        PRESERVE-PLANT
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="text-white hover:bg-lime-900 hover:text-white hover:font-bold rounded-md px-1 py-2 text-sm font-bold md:text-lime-900 dark:text-white dark:hover:bg-white dark:hover:text-lime-900">
                        ABOUT
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
