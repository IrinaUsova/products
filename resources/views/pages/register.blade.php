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
    <div class="container w-25 m-t-150" >
            <form class="row g-3" action="{{ route('register') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="col-12">
                    <label for="inputFio" class="form-label">ФИО</label>
                    <input type="text" class="form-control" name="fio" id="inputFio">
                    @error('fio')
                        <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="inputEmail">
                    @error('email')
                        <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="inputPassword" class="form-label">Пароль</label>
                    <input type="password" class="form-control" name="password" id="inputPassword">
                    @error('password')
                        <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="inputPhone" class="form-label">Телефон</label>
                    <input type="text" class="form-control" name="phone" id="inputPhone">
                    @error('phone')
                        <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="inputImage" class="form-label">Фото профиля</label>
                    <input type="file" class="form-control" name="image" id="inputImage" accept="image/jpg,image/jpeg,image/png"/>
                    @error('image')
                        <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Зарегестрироваться</button>
                </div>
            </form>
    </div>
</body>
</html>
