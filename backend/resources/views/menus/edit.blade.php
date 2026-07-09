<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-warning">
            <h4>Edit Menu</h4>
        </div>

        <div class="card-body">

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('menus.update',$menu->id) }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Menu Title
                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title',$menu->title) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Menu URL
                    </label>

                    <input type="text"
                           name="url"
                           class="form-control"
                           value="{{ old('url',$menu->url) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Parent Menu
                    </label>

                    <select name="parent_id"
                            class="form-select">

                        <option value="">
                            Main Menu
                        </option>

                        @foreach($parents as $parent)

                        <option value="{{ $parent->id }}"
                        {{ $menu->parent_id == $parent->id ? 'selected' : '' }}>

                            {{ $parent->title }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Sort Order
                    </label>

                    <input type="number"
                           name="sort_order"
                           class="form-control"
                           value="{{ old('sort_order',$menu->sort_order) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status"
                            class="form-select">

                        <option value="1"
                        {{ $menu->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0"
                        {{ $menu->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

                <button type="submit"
                        class="btn btn-primary">
                    Update Menu
                </button>

                <a href="{{ route('menus.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
