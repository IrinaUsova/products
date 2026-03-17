<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/js/app.js')
    @vite('resources/sass/register.scss')
    <title>Document</title>
</head>
<body>
    <div class="container w-25">
        <form
            class="row g-3 m-t-250"
            action="{{route('login')}}"
            method="post"
        >
            @csrf
            <div class="col-12">
                <label for="inputEmail1" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="inputEmail1">
                @error('email')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                @enderror
            </div>
            <div class="col-12">
                <label for="inputPassword1" class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" id="inputPassword1">
                @error('password')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                @enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Войти</button>
            </div>
        </form>
    </div>
</body>
</html>
