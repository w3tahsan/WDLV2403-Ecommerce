@extends('layouts.admin')
@section('content')
<div class="row">
    @can('category_access')
    <div class="col-lg-8">
        <form action="{{ route('checked.delete') }}" method="POST">
            @csrf
        <div class="card">
            <div class="card-header">
                <h3>Category List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>
                            <div class="form-check">
                                <label class="form-check-label">
                                    <input type="checkbox" class="form-check-input" id="chkSelectAll">
                                    Check All
                                <i class="input-frame"></i></label>
                            </div>
                        </th>
                        <th>SL</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($categories as $index=>$category)                        
                    <tr>
                        <td>
                            <div class="form-check">
                                <label class="form-check-label">
                                    <input type="checkbox" name="category_id[]" class="form-check-input chkDel" value="{{ $category->id }}">
                                <i class="input-frame"></i></label>
                            </div>
                        </td>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $category->category_name }}</td>
                        <td><img src="{{ asset('uploads/category') }}/{{ $category->category_image }}" alt=""></td>
                        <td>{{ $category->created_at->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-primary btn-icon">
                                <i data-feather="edit"></i>
                            </a>
                            <a href="{{ route('category.delete', $category->id) }}" class="btn btn-danger btn-icon">
                                <i data-feather="trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </table>
                <div class="my-3">
                    <button type="submit" class="btn btn-danger d-none del_btn">Delete Checked</button>
                </div>
            </div>
        </div>
        </form>
    </div>
    @endcan
    @can('category_add')
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add New Category</h3>
            </div>
            <div class="card-body">
                @if (session('category'))
                    <div class="alert alert-success">{{ session('category') }}</div>
                @endif
                <form action="{{ route('store.category') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" class="form-control"> 
                        @error('category_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror 
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <input type="file" name="category_image" class="form-control">
                        @error('category_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror   
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Add Category</button>  
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
</div>
@endsection

@section('script')
<script>
    let del_btn = document.querySelector('.del_btn');
    let chkSelectAll = document.querySelector('#chkSelectAll');

$("#chkSelectAll").on('click', function(){
    $(".chkDel").prop("checked", this.checked);
    if ($(".chkDel:checked").length > 0) {
        del_btn.classList.remove('d-none');
    } else {
        del_btn.classList.add('d-none');
    }
});

$(".chkDel").on('change', function() {
    if ($(".chkDel:checked").length > 0) {
        del_btn.classList.remove('d-none'); 
    } else {
        del_btn.classList.add('d-none');
    }
});

</script>
@endsection