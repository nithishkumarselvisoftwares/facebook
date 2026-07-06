<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body style=" background-color:white font-family: Arial, sans-serif;">

    <img src="{{ $message->embed(public_path('images/logo.png')) }}"
         alt="Logo"
         width="100%">

    <h1 style="color:black; font-weight: bold;">
        Hello <b>{{ $name ?? 'user' }}</b>, Your Account Created Successfully <a href="https://iconscout.com/icons/verified-badge" class="text-underline font-size-sm" target="_blank"></a> <a href="https://iconscout.com/contributors/ihdizein" class="text-underline font-size-sm" target="_blank"></a>
    </h1>
<button style="background-color: cyan; color: white; padding:10px; align-content:center; border-radius: 5px;"><a href="http://localhost:8000/dashboard">Login</a></button>
</body>
</html>