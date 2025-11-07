@extends('layouts.admin')
@section('content')
@can('product_access')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3>Product List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>SKU</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Preview</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($products as $index=>$product)                        
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->rel_to_cat->category_name }}</td>
                        <td>{{ $product->rel_to_subcat->subcategory_name }}</td>
                        <td><img src="{{ $product->preview }}" alt=""></td>
                        <td>
                            <a href="{{ route('product.view', $product->id) }}" class="btn btn-primary btn-icon">
                                <i data-feather="eye"></i>
                            </a>
                            <a title="Inventory" href="{{ route('inventory', $product->id) }}" class="btn btn-success btn-icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </a>
                            @can('product_delete')
                            <a href="{{ route('product.delete', $product->id) }}" class="btn btn-danger btn-icon">
                                <i data-feather="trash"></i>
                            </a>
                            @endcan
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