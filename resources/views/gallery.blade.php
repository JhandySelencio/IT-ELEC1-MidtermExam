<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    @vite('resources/css/style.css')
</head>
<body>
    <div class="displayCon">
        <div class="headInfoCon">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/aboutme') }}">About Me</a>
            <a href="{{ url('/gallery') }}">Gallery</a>
        </div>
        <div id="overHeadCon2"></div>
        <h2>Gallery</h2>
        <div class="galleryCon">
            <img src="gallery/1.jpg" alt="Picture 1">
            <img src="gallery/2.jpg" alt="Picture 2">
            <img src="gallery/3.jpg" alt="Picture 3">
            <img src="gallery/4.jpg" alt="Picture 4">
            <img src="gallery/5.jpg" alt="Picture 5">
            <img src="gallery/6.jpg" alt="Picture 6">
            <img src="gallery/7.jpg" alt="Picture 7">
            <img src="gallery/8.jpeg" alt="Picture 8">
            <img src="gallery/9.jpeg" alt="Picture 9">
            <img src="gallery/10.jpeg" alt="Picture 10">
            <img src="gallery/11.jpeg" alt="Picture 11">
            <img src="gallery/12.jpeg" alt="Picture 12">
            <img src="gallery/13.jpeg" alt="Picture 13">
            <img src="gallery/14.jpeg" alt="Picture 14">
            <img src="gallery/15.jpeg" alt="Picture 15">
        </div>
    </div>
</body>
</html>