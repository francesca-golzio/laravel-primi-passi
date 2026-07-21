<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Import Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

  <title>Laravel primi passi</title>
</head>

<body>

  <!-- <header>

    <div class="container">

      <h1>Primi passi con Laravel</h1>

      <nav>
        <ul class="nav justify-content-center">
          <li class="nav-item">
            <a class="nav-link active" href="{{ route('home') }}" aria-current="page">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('about') }}">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('contact') }}">Contact</a>
          </li>
        </ul>
      </nav>

    </div>

  </header> -->

  <x-header></x-header>

  <main>
    <div class="container-fluid text-center p-3 mt-3">

      <h2>Hello world</h2>
      
      <img src="https://picsum.photos/id/65/600/400" alt="Sunrise" title="Hello Sunshine!">

    </div>
  </main>

</body>

</html>