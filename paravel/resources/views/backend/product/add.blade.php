@extends('layouts.admin')
@section('content')
@can('product_add')
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Add New Product</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-lg-2">
                                <div class="mb-3">
                                    <label class="form">Product SKU</label>
                                    <input type="text" name="sku" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label class="form">Select Category</label>
                                    <select id="category" name="category_id" class="form-control">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-3">
                                    <label class="form">Select Sub Category</label>
                                    <select name="subcategory_id" class="form-control" id="sub">
                                        <option value="">Select Sub Category</option>
                                        @foreach ($subcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}">{{ $subcategory->subcategory_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form">Tags</label>
                                    <select name="tag_id[]" class="js-example-basic-multiple form-control" multiple="multiple">
                                        @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}">{{ $tag->tag_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-3">
                                    <label class="form">Product Name</label>
                                    <input type="text" name="product_name" class="form-control">
                                </div>
                            </div>
                            
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label class="form-label">Short Description</label>
                                    <input type="text" name="short_desp" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Long Description</label>
                                    <textarea id="summernote" name="long_desp" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Preview</label>
                                    <input type="file" name="preview" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Gallery</label>
                                    <input type="file" name="gallery[]" class="form-control" multiple>
                                </div>
                            </div>
                            <div class="pt-4 m-auto col-lg-3">
                                <div class="mb-3">
                                    <button class="py-3 pb-4 btn btn-primary form-control">Add Product</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endcan
@endsection
@section('script')

    <script>
        let category = document.querySelector('#category');
        let sub = document.querySelector('#sub');
        category.onchange = ()=>{      
            let category_id = category.options[category.selectedIndex].value; 

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url:'/getSubcategory',
                type:'POST',
                data:{'category_id':category_id },
                success: function (data) {                    
                    sub.innerHTML = data;
                }
            });


        }

    </script>

    <script>
         $('.js-example-basic-multiple').select2({
            placeholder: "Select Tag",
         });

         $('#summernote').summernote();
    </script>

    @if (session('product_added'))
        <script>
            Swal.fire({
            position: "top-end",
            icon: "success",
            title: "{{ session('product_added') }}",
            showConfirmButton: false,
            timer: 1500
            });
        </script>
    @endif
@endsection

@section('styles')
<style>
    .panel-heading {
        background: #ddd!important
    }
</style>
@endsection