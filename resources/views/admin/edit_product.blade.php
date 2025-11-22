@extends('backend.master') 

@section('main')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit product</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Add product</h3>
                        </div>
                        <form action="{{ route('update_product',$product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>product</label>
                                    <select class="form-control" name="category_id">
                                        <option selected disabled>Open to select</option>
                                        @foreach ($categories as $category )
                                        <option value="{{ $category->id }}" {{ $category->id==$product->category_id?'selected':""}}>{{ $category->category_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label >Product Title</label>
                                    <input type="text" name="title" class="form-control"  placeholder="Title" value="{{ $product->title }}">
                                </div>
                                
                                <div class="form-group">
                                    <label >Qty</label>
                                    <input type="text" name="Qty" class="form-control"  placeholder="quantity" value="{{ $product->Qty }}">
                                </div>
                                
                                <div class="form-group">
                                    <label >Price</label>
                                    <input type="text" name="price" class="form-control"  placeholder="price" value="{{ $product->price }}">
                                </div>
                                
                                <div class="form-group">
                                    <label >Discount price</label>
                                    <input type="text" name="discount_price" class="form-control"  placeholder="discount price" value="{{ $product->discount_price }}">
                                </div>
                                <div class="form-group">
                                    <label >Description</label>
                                    <textarea type="text" name="description" class="form-control"  placeholder="discount price" >{{ $product->description }}</textarea>
                                </div>
                                <div class="form_group">
                                    <label  >Selected Image</label></br>
                                    <img height="100" width="100" src="\photo_products\{{ $product->image }}">
                                </div>
                                <div class="form-group">
                                    <label >New Image</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="image">
                                            <label class="custom-file-label" >Choose Image</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection