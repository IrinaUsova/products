<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="ProductModalLabel"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
    </div>
    <div class="modal-body">
        <div class="product-modal-page">
            <form action="{{route('products.store')}}" method="post" enctype="multipart/form-data">
                @csrf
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
                        value=""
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
                        value=""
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
                        value=""
                        class="form-control"
                    />
                    @error('price')
                    <span class="invalid-feedback d-block">{{$message}}</span>
                    @enderror
                </div>
                <label for="category-product">Категории</label>
                <div class="input-container category-name" id="container-category-product">

                </div>

                <select id="id_categories_name" class="form-select" onchange="window.selectCategoryInNewProduct()">
                    <option selected>Выберите категорию</option>
                    @foreach($categories as $category)
                        <option id="id_categories_option" value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
                <input type="hidden" id="categories_id" name="categories" value="" class="hidden"/>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-secondary">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </div>
</div>
