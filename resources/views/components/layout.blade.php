<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

    
</head>
<body>
        <x-header title='hoofding'>
            <h1>My Awesome Blog</h1>
            <p>Sharing insights, tutorials, and stories.</p>
        </x-header>
        
        <div title="{{ $title }}">
            {{ $slot }}      
        
            <x-footer class="main" title="footer">Copyright</x-footer>
        </div>
</body>
</html>