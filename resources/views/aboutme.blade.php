<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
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
        <h2>Curriculum Vitae</h2>
        <br>
        <h3 id="overHeadCon">Personal Information</h3>
        <div class="infoCon">
            <p><b>Name:</b> Jhandy T. Selencio<br>
               <b>Email:</b> jhandyselencio1@gmail.com<br>
               <b>Phone:</b> 63+ 0994 895 1107<br>
               <b>Address:</b> Lapu-Lapu City, Cebu City, Philippines
            </p>
        </div>
        <br>
        <h3 id="overHeadCon">Educational Background</h3>
        <div class="infoCon">
            <p><b>Bachelor of Science in Information Technology (BSIT)</b>
               University of Cebu Lapu-Lapu Mandaue<br>
               A. C. Cortes Ave, Mandaue City<br>
               (S.Y. 2022 - Present)
           </p>
           <p><b>Senior High School (GAS)</b><br>
               University of Cebu Lapu-Lapu Mandaue<br>
               A. C. Cortes Ave, Mandaue City<br>
               (S.Y. 2020 - 2022)
           </p>
           <p><b>Junior High School</b><br>
                Babag National High School
                Purok Butterfly, Babag 1, Lapu-Lapu City 
                (S.Y. 2017-2020)
           </p>
           <p><b>Elementary School</b><br>
                Babag 1 Elementary School
                Purok Butterfly, Babag 1, Lapu-Lapu City
                (S.Y. 2011-2017)
           </p>
        </div>
        <br>
        <h3 id="overHeadCon">Skills</h3>
        <div class="infoCon">
            <ul>
                <li>Programming: C, C#, PHP, HTML, CSS, JavaScript, Java</li>
                <li>Networking: Basic Cisco and IP configuration</li>
                <li>Database Management: MySQL</li>
                <li>Tools: Visual Studio, VS Code, XAMPP, Herd</li>
            </ul>
        </div>
        <br>
        <h3 id="overHeadCon">Certification & Achievements</h3>
        <div class="infoCon">
            <ul>
                <li>CCNA: Introduction to Networks</li>
                <li>IBM: Data Fundementals</li>
            </ul>
        </div>
    </div>
</body>
</html>