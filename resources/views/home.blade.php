<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Home</title>
</head>
<body>
    <h1>Encurtador de url</h1>
    @if($errors->any())
        <div>
            @foreach($errors->all() as $error)
                {{$error}}
            @endforeach
        </div>
    @endif
    <div>
        <form action="{{route('url.Shorten')}}" method="post">
            @csrf
            <label for="urlInput">URL:</label> <input type="text" name="urlInput" id="urlInput">
            <button type="submit">Encurtar</button>
        </form>
        <hr>
        @if(isset($encurtedUrl))
            <div>
                <input id="encurtedUrl" type="text" value="{{$encurtedUrl}}" disabled>
                <button onclick="encurtedUrlCopy()">Copiar</button>
            </div>
        @endif
    </div>
<script>
    function encurtedUrlCopy(){
        let urlEncurtedVar = document.getElementById('encurtedUrl').value;
        navigator.clipboard.writeText(urlEncurtedVar);
    }
</script>
</body>
</html>
