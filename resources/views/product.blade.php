<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="ProductModalLabel">{{$product->name}}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
    </div>
    <div class="modal-body">
        <div class="product-modal-page">
            <form action="{{route('products.update', $product->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="add-container">
                    <img src="{{ $product->image }}" class="card-img-top" alt="img">
                </div>
                <div class="input-container justify-content-center">
                    <input type="file" name="image" accept="image/jpg,image/jpeg,image/png"/>
                    @error('image')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="input-container">
                    <label for="price">Название</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{$product->name}}"
                        class="form-control"
                    />
                    @error('name')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="input-container">
                    <label for="price">Описание</label>
                    <input
                        type="text"
                        id="description"
                        name="description"
                        value="{{$product->description}}"
                        class="form-control"
                    />
                    @error('description')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <div class="input-container">
                    <label for="price">Цена</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{$product->price}}"
                        class="form-control"
                    />
                    @error('price')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <label for="category-product">Категории</label>
                <div class="input-container category-name" id="container-category-product">
                    @foreach($product->categories as $category)
                        <div class="category-product" id="category-product-{{$category->id}}" onclick="window.deleteCategory({{$category->id}})">
                            {{$category->name}}
                        </div>
                    @endforeach
                </div>

                <select id="id_categories_name" class="form-select" onchange="window.selectCategory()">
                    <option selected disabled>Выберите категорию</option>
                    @foreach($categories as $category)
                        <option id="id_categories_option" value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
                <input type="hidden" id="categories_id" name="categories" value="{{json_encode($product->categories->pluck('id'))}}" class="hidden"/>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </div>
</div>
