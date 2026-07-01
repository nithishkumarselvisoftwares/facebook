<!-- signin.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Facebook</title>
    <script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="shortcut icon" href="./images/fb.jpeg " sizes="32x32" class="bg-blue-600" type="image/x-icon">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="shortcut icon" href="{{ asset('images/logo-300.png') }}" type="image/png">
</head>

<body>

    <div class="md:flex flex-2 md:justify-between margin-0 p-0">
        <hr>

        <div class="flex md:flex-2 md:w-9/12  md:justify-between">
            <div>
                <svg viewBox="0 0 24 24" fill="currentColor" width="1em" height="1em"
                    class="x1lliihq x2lah0s x1k90msu x2h7rmj x1qfuztq x1fey0fg xy75621 xni59qk text-7xl ml-55 mt-8 md:m-10 text-blue-600">
                    <path
                        d="M22 12.037C22 6.494 17.523 2 12 2S2 6.494 2 12.037c0 4.707 3.229 8.656 7.584 9.741v-6.674H7.522v-3.067h2.062v-1.322c0-3.416 1.54-5 4.882-5 .634 0 1.727.125 2.174.25v2.78a12.807 12.807 0 0 0-1.155-.037c-1.64 0-2.273.623-2.273 2.244v1.085h3.266l-.56 3.067h-2.706V22C18.164 21.4 22 17.168 22 12.037z">
                    </path>
                </svg>
                <div class="md:mt-110 md:ml-10">
                    <p class=" hidden md:block flex content-end  text-6xl font-extrabold">Explore <br> the<br>
                        things<br> </p>
                    <span class="hidden md:block text-6xl font-extrabold text-cyan-600">you love.</span>
                </div>
            </div>

            <div class="hidden xl:block ">
                <img src="{{ asset('assets/bg.webp') }}" class="h-200">
            </div>
        </div>
        <hr class="mt-15 w-full border-gray-300 md:hidden">

        <div class="border-l border-gray-400 md:p-15  flex ">
            @yield('content')
        </div>

    </div>
    </div>

    </div>
    <!-- <div class="flex flex-col justify-center items-center">
    <div><a href="">English (UK)</a> <a>தமிழ்</a> <a href="">తెలుగు</a> <a href="">ಕನ್ನಡ </a> <a href="">اردو</a> <a href="">हिन्दी</a> <a href="">മലയാളം</a> <a href=""> More languages…</a></div>
    <div><a href="">Sign up</a><a href="">Log in</a><a href="">Messenger</a><a href="">Facebook Lite</a><a href="">Video</a><a href="">Meta Pay</a><a href="">Meta Store</a><a href="">Meta Quest</a><a href="">Ray-Ban Meta</a><a href="">Meta AI</a><a href="">Instagram</a><a href="">Threads</a><a href="">Privacy Policy</a></div>  
    <div><a href="">Privacy Centre</a><a href="">About</a><a href="">Create ad</a><a href="">Create Page</a><a href="">Developers</a><a href="">Careers</a><a href="">Cookies</a><a href="">AdChoices</a><a href="">Terms</a><a href="">Help</a><a href="">Contact uploading and non-users</a></div>
    <div>Meta © 2026</div>
</div> -->
    
</body>

</html>