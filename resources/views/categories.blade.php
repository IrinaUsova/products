@extends('layouts.app')

@section('js')
    @parent
    @vite('resources/js/categories.js')
@endsection

@section('css')
    @parent
    @vite('resources/sass/categories.scss')
@endsection

@section('content')
    <section class="categories-section-container">
        <div class="category-container">
            <form class="category-form-container" action="{{ route('categories.store') }}" method="post">
                @csrf
                <div class="cell-left">
                    <div class="input-container">
                        <input type="text" name="name" class="form-control"/>
                        @error('name')
                            <span class="invalid-feedback d-block">{{$message}}</span>
                        @enderror
                    </div>
                </div>
                <div class="cell-right">
                    <button type="submit" class="btn btn-primary">
                        Добавить
                    </button>
                </div>
            </form>
        </div>
        @foreach($categories as $category)
            <div class="category-container">
                <div id="id_base_container_{{$category->id}}" class="category-form-container">
                    <div class="cell-left">{{$category->name}}</div>
                    <div class="cell-right">
                        <button type="button" class="btn btn-primary" onclick="window.categoryViewForm({{ $category->id }}, true)">
                            Редактировать
                        </button>
                    </div>
                </div>
                <form id="id_edit_container_{{$category->id}}" class="category-form-container"
                      action="{{ route('categories.update', $category->id) }}" method="post" style="display: none">
                    @csrf
                    @method('PUT')
                    <div class="cell-left">
                        <div class="input-container">
                            <input type="text" name="name" value="{{$category->name}}" class="form-control"/>
                            @error('name')
                                <span class="invalid-feedback d-block">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="cell-right">
                        <button type="submit" class="btn btn-primary">
                            Сохранить
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="window.categoryViewForm({{ $category->id }}, false)">
                            Отмена
                        </button>
                    </div>
                </form>
            </div>

        @endforeach
        <div class="m-t-20">
            {{ $categories->links() }}
        </div>
    </section>
@endsection
