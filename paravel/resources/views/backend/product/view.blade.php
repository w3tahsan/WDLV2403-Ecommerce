@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3>Product Details</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <td>SKU:</td>
                        <td>{{ $product->sku }}</td>
                    </tr>
                    <tr>
                        <td>Category:</td>
                        <td>{{ $product->rel_to_cat->category_name }}</td>
                    </tr>
                    <tr>
                        <td>Sub Category:</td>
                        <td>{{ $product->rel_to_subcat->subcategory_name }}</td>
                    </tr>
                    <tr>
                        <td>Tags:</td>
                        <td>
                            @php
                                $after_explode = explode(',', $product->tags_id);
                                foreach ($after_explode as $tag) {
                                    $tags = App\Models\Tag::find($tag);
                                    echo '<span class="badge badge-primary mx-1">'.$tags->tag_name.'</span>';
                                }
                            @endphp
                        </td>
                    </tr>
                    <tr>
                        <td>Product Name:</td>
                        <td>{{ $product->product_name }}</td>
                    </tr>
                    <tr>
                        <td>Slug</td>
                        <td>{{ $product->slug }}</td>
                    </tr>
                    <tr>
                        <td>Short Description</td>
                        <td>{{ $product->short_desp }}</td>
                    </tr>
                    <tr>
                        <td>Long Description</td>
                        <td>{!! $product->long_desp !!}</td>
                    </tr>
                    <tr>
                        <td>Preview</td>
                        <td><img src="{{ $product->preview }}" alt=""></td>
                    </tr>
                    <tr>
                        <td>Gallery</td>
                        <td>
                            @foreach ($product->rel_to_gal as $gallery)
                                <img src="{{ $gallery->gallery }}" alt="">
                            @endforeach
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection