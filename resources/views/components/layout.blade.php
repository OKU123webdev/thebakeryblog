<!doctype html>

<title>The Bakery Blog</title>
<link rel="stylesheet" href="/app.css">
<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Google fonts -->
<link href="https://fonts.googleapis.com/css2?family=Ribeye&display=swap" rel="stylesheet">

<!-- CSS -->
<style>
    body {
        background-color: #f8f9fa;
    }

    .navbar{
        color: grey;
        border-bottom: 2px solid #D4A373;
    }

    .navbar-brand{
        color:#D4A373;
        font-size: 2em;
        font-family: 'Ribeye', cursive;
    }


    button.fave-btn{
    border-color: rgb(235, 52, 97) !important; 
    color: rgb(235, 52, 97) !important;
    background-color: transparent !important;
    }

    button.fave-btn:hover {
        background-color: rgb(235, 52, 97, 0.1)!important;
        color: rgb(235, 52, 97)!important;
    }

    button.fave-btn i {
        color: inherit;
    }
</style>



<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>

<body>
    <!-- Nav bar -->
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container">
            <!-- Page title -->
            <a class="navbar-brand" href="/">The Bakery Blog</a>

            <!-- Right side links -->
            <div class="d-flex ms-auto">
                <!-- guest user -->
                @guest
                    <!-- Login -->
                    <a class="nav-link me-4" href="/login">Login</a>
                    <!-- Register -->
                    <a class="nav-link" href="/register">Register</a>
                @endguest

                <!-- authenticated user -->
                @auth 
                    <span class="fw-bold me-4" style="color:#D4A373"> Welcome, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="nav-link p-0 m-0 algin-baseline">Logout</button>
                    </form>
                @endauth
            </div>
                




           
        </div>
    </nav>


   <!-- Main content -->
   <div class="container"> 
        {{ $slot }}
   </div>

   <!-- flash message -->
   <x-flash/>

   <!-- Bootstrap -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

   <script src="/app.js"></script>
   
</body>