@extends('layouts.admin')

@section('content')
@can('trash_category')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Trash Category List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($trash_categories as $index=>$category)                        
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $category->category_name }}</td>
                        <td><img src="{{ asset('uploads/category') }}/{{ $category->category_image }}" alt=""></td>
                        <td>{{ $category->created_at->diffForHumans() }}</td>
                        <td>
                            <a title="Restore" href="{{ route('category.restore', $category->id) }}" class="btn btn-success btn-icon">
                                <i data-feather="rotate-cw"></i>
                            </a>
                            <a data-id="{{ route('category.trash.delete', $category->id) }}" class="btn btn-danger btn-icon del">
                                <i data-feather="trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection

@section('script')
    <script>
        let del = document.querySelectorAll('.del');
        let delButtons = Array.from(del);

        delButtons.map(item => {
            item.onclick = function() {
                let link = item.dataset.id;
                Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = link
                    }
                });
            };
        });
    </script>

    @if (session('del_success'))
        <script>
            Swal.fire({
            title: "Deleted!",
            text: "{{ session('del_success') }}",
            icon: "success"
            });
        </script>
    @endif
@endsection
