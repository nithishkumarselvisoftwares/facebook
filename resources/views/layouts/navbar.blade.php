<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

<script src="https://code.jquery.com/jquery-4.0.0.min.js"
    integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao="
    crossorigin="anonymous"></script>

<nav class="bg-black p-4 sticky top-0 z-50">

    <div class="flex items-center justify-between">

        <div class="flex items-center gap-2 sm:gap-3 min-w-0">

            <p class="text-white capitalize text-2xl sm:text-3xl lg:text-4xl font-mono font-bold leading-none flex items-center shrink-0">
                Facebook
            </p>

            <a href="{{ route('dashboard') }}#postcreate" id="create"
                class="flex items-center gap-2 px-3 sm:px-6 lg:px-8 rounded-2xl py-2 lg:py-3 bg-white text-black font-bold text-sm sm:text-base lg:text-lg ml-1 sm:ml-4 shrink-0">
                <i class="fa-regular fa-square-plus text-xl lg:text-2xl"></i>
                <span class="hidden sm:inline">Create</span>
            </a>

        </div>

        <!-- DESKTOP NAV -->
        <div class="hidden lg:flex items-center gap-6 ml-auto text-white">

            <a href="{{ route('dashboard') }}" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-house mr-1"></i>
                Home
            </a>

            <form action="{{ route('search.results') }}" method="GET" class="flex items-center gap-2">
                <input type="search" name="search" placeholder="Search"
                    class="text-black px-4 py-2 rounded-2xl bg-white outline-none w-52">

                <button type="submit"
                    class="text-black w-10 h-10 rounded-full bg-white flex items-center justify-center">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <a href="{{ route('explore.show') }}" class="font-bold p-2 text-lg">
                <i class="fa-regular fa-compass mr-1"></i>
                Explore
            </a>

            <a href="{{ route('reels.show') }}" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-film mr-1"></i>
                Reels
            </a>

            <a href="{{ route('settings.show') }}" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-gear mr-1"></i>
                Settings
            </a>

            <a href="{{ route('profile.show') }}" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-user mr-1"></i>
                Profile
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="text-black font-bold bg-white px-8 py-2 rounded-2xl">
                    Log Out
                    <i class="fa-solid fa-right-from-bracket ml-1"></i>
                </button>
            </form>

        </div>

        <!-- MOBILE TOGGLE BUTTON -->
        <button type="button" id="mobileNavToggle"
            class="lg:hidden text-white w-11 h-11 rounded-full flex items-center justify-center hover:bg-white/10 shrink-0 ml-2">
            <i class="fa-solid fa-bars text-2xl"></i>
        </button>

    </div>

    <!-- MOBILE NAV -->
    <div id="mobileNavPanel" class="hidden lg:hidden mt-4 pt-4 border-t border-white/10 space-y-3 text-white">

        <form action="{{ route('search.results') }}" method="GET" class="flex items-center gap-2">
            <input type="search" name="search" placeholder="Search"
                class="text-black px-4 py-2 rounded-2xl bg-white outline-none flex-1 min-w-0">

            <button type="submit"
                class="text-black w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <a href="{{ route('dashboard') }}"
            class="font-bold p-2 text-lg flex items-center gap-2 rounded-xl hover:bg-white/10">
            <i class="fa-solid fa-house w-5"></i>
            Home
        </a>

        <a href="{{ route('dashboard') }}"
            class="font-bold p-2 text-lg flex items-center gap-2 rounded-xl hover:bg-white/10">
            <i class="fa-regular fa-compass w-5"></i>
            Explore
        </a>

        <a href="{{ route('dashboard') }}"
            class="font-bold p-2 text-lg flex items-center gap-2 rounded-xl hover:bg-white/10">
            <i class="fa-solid fa-film w-5"></i>
            Reels
        </a>

        <a href="{{ route('settings.show') }}"
            class="font-bold p-2 text-lg flex items-center gap-2 rounded-xl hover:bg-white/10">
            <i class="fa-solid fa-gear w-5"></i>
            Settings
        </a>

        <a href="{{ route('profile.show') }}"
            class="font-bold p-2 text-lg flex items-center gap-2 rounded-xl hover:bg-white/10">
            <i class="fa-solid fa-user w-5"></i>
            Profile
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="text-black font-bold bg-white px-8 py-2 rounded-2xl w-full">
                Log Out
                <i class="fa-solid fa-right-from-bracket ml-1"></i>
            </button>
        </form>

    </div>

</nav>

<script>
    $(document).ready(function () {

        $('#mobileNavToggle').on('click', function () {
            $('#mobileNavPanel').stop(true, true).slideToggle(250);
            $(this).find('i').toggleClass('fa-bars fa-xmark');
        });

        $('#mobileNavPanel').on('click', 'a', function () {
            $('#mobileNavPanel').stop(true, true).slideUp(200);
            $('#mobileNavToggle i').removeClass('fa-xmark').addClass('fa-bars');
        });

        $(window).on('resize', function () {
            if (window.matchMedia('(min-width: 1024px)').matches) {
                $('#mobileNavPanel').removeAttr('style');
                $('#mobileNavToggle i').removeClass('fa-xmark').addClass('fa-bars');
            }
        });

    });
</script>