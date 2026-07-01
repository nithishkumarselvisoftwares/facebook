<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
<script src="https://code.jquery.com/jquery-4.0.0.min.js"
    integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>

<nav class="bg-black p-4 rounded-b-2xl sticky top-0 z-50">
    <div class="flex items-center">
        <div class="flex items-center gap-3">
            <p class="text-white capitalize text-4xl font-mono font-bold leading-none flex items-center">
                Facebook
            </p>


            <a href="{{ route('dashboard') }}#postcreate" id="create"
                class="flex items-center gap-2 px-8 rounded-2xl py-3 bg-white text-black font-bold text-lg ml-4">
                <i class="fa-regular fa-square-plus text-2xl"></i>
                Create
            </a>
        </div>
        <div class="flex items-center gap-6 ml-auto text-white">

            <a href="" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-house mr-1"></i>Home
            </a>


            <form action="" method="GET" class="flex items-center gap-2">
                <input type="search" name="search" placeholder="Search"
                    class="text-black px-4 py-2 rounded-2xl bg-white outline-none w-52">

                <button type="submit"
                    class="text-black w-10 h-10 rounded-full bg-white flex items-center justify-center">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <a href="" class="font-bold p-2 text-lg">
                <i class="fa-regular fa-compass mr-1"></i>Explore
            </a>

            <a href="" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-film mr-1"></i>Reels
            </a>

            <a href="" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-gear mr-1"></i>Settings
            </a>

            <a href="" class="font-bold p-2 text-lg">
                <i class="fa-solid fa-user mr-1"></i>Profile
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="text-black font-bold bg-white px-8 py-2 rounded-2xl">
                    Log Out
                    <i class="fa-solid fa-right-from-bracket ml-1"></i>
                </button>
            </form>

        </div>
    </div>
</nav>