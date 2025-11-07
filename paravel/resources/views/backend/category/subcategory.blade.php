@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Subcategory List</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach ($categories as $category)
                        <div class="col-lg-6 my-2">
                            <div class="card">
                                <div class="card-header">
                                    <h4>{{ $category->category_name }}</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>SL</th>
                                            <th>Subcategory</th>
                                            <th>Action</th>
                                        </tr>
                                        @foreach ($category->rel_to_subcategory as $index=>$subcategory)                                    
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td>{{ $subcategory->subcategory_name }}</td>
                                            <td>
                                                <a href="" class="btn btn-danger btn-icon">
                                                    <i data-feather="trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                  
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add New Subcategory</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('subcategory.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subcategory Name</label>
                        <input type="text" name="subcategory_name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Add Subcategory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
    @if (session('exist'))
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "{{ session('exist') }}",
            });
        </script>
    @endif
@endsection