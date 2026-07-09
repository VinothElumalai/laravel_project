<!DOCTYPE html>
<html>
<head>
    <title>Menu List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        ul.tree {
            list-style: none;
            padding-left: 20px;
        }

        ul.tree li {
            margin: 8px 0;
        }

        .menu-box {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            background: #f8f9fa;
        }

        .submenu {
            margin-left: 30px;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h3>Menu List</h3>

        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            Add Menu
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <ul class="tree">

        @foreach($menus as $menu)

            @if($menu->parent_id == null)

                <li>

                    <div class="menu-box">

                        <strong>{{ $menu->title }}</strong>

                        @if($menu->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif

                        <br>

                        <small>{{ $menu->url }}</small>

                        <div class="mt-2">

                            <a href="{{ route('menus.edit',$menu->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="{{ route('menus.delete',$menu->id) }}"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this menu?')">
                                Delete
                            </a>

                        </div>

                    </div>

                    <ul class="tree submenu">

                        @foreach($menus as $submenu)

                            @if($submenu->parent_id == $menu->id)

                                <li>

                                    <div class="menu-box">

                                        ➜ <strong>{{ $submenu->title }}</strong>

                                        @if($submenu->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif

                                        <br>

                                        <small>{{ $submenu->url }}</small>

                                        <div class="mt-2">

                                            <a href="{{ route('menus.edit',$submenu->id) }}"
                                               class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <a href="{{ route('menus.delete',$submenu->id) }}"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Delete this submenu?')">
                                                Delete
                                            </a>

                                        </div>

                                    </div>

                                </li>

                            @endif

                        @endforeach

                    </ul>

                </li>

            @endif

        @endforeach

    </ul>

</div>

</body>
</html>
