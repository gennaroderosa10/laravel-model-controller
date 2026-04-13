<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <body>

<div class="container my-5">
    <h1 class="mb-4">🎬 Film</h1>

    <div class="row g-4">
        @foreach ($movies as $movie)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $movie->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $movie->original_title }}</h6>
                        <ul class="list-unstyled mt-3">
                            <li><strong>Nazionalità:</strong> {{ $movie->nationality }}</li>
                            <li><strong>Data:</strong> {{ $movie->date }}</li>
                            <li><strong>Voto:</strong> ⭐ {{ $movie->vote }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</body>
</html>