<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    @vite('resources/css/style.css')
</head>
<body>
    <div class="displayCon">
        <div class="headInfoCon">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/aboutme') }}">About Me</a>
            <a href="{{ url('/gallery') }}">Gallery</a>
        </div>
        <br>
        <div id="overHeadCon2"></div>
        <h2>Welcome to my Home Page</h2>
        <br>
        <div>
            <h3 id="overHeadCon">What is Laravel?</h3>
            <div class="infoCon">
                <p>Laravel is a PHP framework for building modern web applications. It uses the <b>Model–View–Controller (MVC)</b> design pattern, making code clean and organized. Laravel includes tools for routing, authentication, database management, and templating through <b>Blade</b>, helping developers create secure and efficient systems quickly.</p>
            </div>  
        </div>
        <br>
        <br>
        <div>
            <h3 id="overHeadCon">Setting up Laravel</h3>
            <div class="infoCon">
                <p>Follow these steps to install and configure Laravel on your computer.</p>
            </div>
            <h3>Step 1: Prerequisites</h3>
            <div class="infoCon">
                <p>Before installing Laravel, make sure these are installed:<br>
                • PHP 8.1 or higher<br>
                • Composer<br>
                • Node.js and NPM<br>
                • A web server (Apache or Nginx)<br>
                • MySQL or another database</p>
            </div>
            <h3>Step 2: Installing Laravel</h3>
            <div class="infoCon">
                <p>You can install Laravel in two ways:</p>
                <div> <!-- Option 1 -->
                <p><b>Option 1: Using Composer</b><br>
                    Run the following command:<br></p>
                </div>
                <div class="codeSnippetCon">
                    <p>composer create-project –prefer-dist laravel/laravel myproject</p>
                </div>
                <div> <!-- Option 2 -->
                <p><b>Option 2: Using Laravel Installer</b><br>
                    Install the Laravel installer globally:<br></p>
                </div>
                <div class="codeSnippetCon">
                    <p>composer global require aravel/installer</p>
                </div>
                <p>Then create a new project:</p>
                <div class="codeSnippetCon">
                    <p>laravel new myproject</p>
                </div>
            </div>
            <h3>Step 3: Directory Structure Overview</h3>
            <div class="infoCon">
            <p>After installation, your Laravel project will include folders such as:<br>
               • app/: Application logic (models, controllers, etc.)<br>
               • routes/: Web and API routes<br>
               • resources/: Views and front-end files<br>
               • database/: Migrations and seeders<br>
               • config/: Configuration files<br>
               • public/: Entry point for the web server</p>
            </div>
            <h3>Step 4: Running the Development Server</h3>
            <div class="infoCon">
                <p>Navigate to your Laravel project directory and run:</p>
                <div class="codeSnippetCon">
                    <p>cd myproject</p>
                </div>
                <br>
                <div class="codeSnippetCon">
                    <p>php artisan serve</p>
                </div>
                <p>Then open <b>http://127.0.0.1:8000</b> in your browser to view the Laravel welcome page.</p>
            </div>
            <h3>Step 5: Environment Configuration</h3>
            <div class="infoCon">
                <p>Laravel uses the .env file to manage environment variables such as app name, database credentials, and debug settings.</p>
                <p>Example configuration:</p>
                <div class="codeSnippetCon">
                <p>APP_NAME=Laravel<br>
                   APP_ENV=local<br>
                   APP_KEY=base64:...<br>
                   APP_DEBUG=true<br>
                   APP_URL=http://127.0.0.1:8000<br>
                   DB_CONNECTION=mysql<br>
                   DB_HOST=127.0.0.1<br>
                   DB_PORT=3306<br>
                   DB_DATABASE=mydatabase<br>
                   DB_USERNAME=root<br>
                   DB_PASSWORD=</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>