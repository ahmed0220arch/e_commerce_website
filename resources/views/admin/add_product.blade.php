@extends('backend.master') 

@section('main')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Product Form</h1>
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
                            <h3 class="card-title">Add Product</h3>
                        </div>
                        <form action="{{ route('create_product') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select class="form-control" name="category_id">
                                        <option Selected>Open to select</option>
                                        @foreach ($categories as $category )
                                        <option value="{{ $category->id }}">{{ $category->category_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label >Product Title</label>
                                    <input type="text" name="title" class="form-control"  placeholder="Title">
                                </div>
                                
                                <div class="form-group">
                                    <label >Qty</label>
                                    <input type="text" name="Qty" class="form-control"  placeholder="quantity">
                                </div>
                                
                                <div class="form-group">
                                    <label >Price</label>
                                    <input type="text" name="price" class="form-control"  placeholder="price">
                                </div>
                                
                                <div class="form-group">
                                    <label >Discount price</label>
                                    <input type="text" name="discount_price" class="form-control"  placeholder="discount price">
                                </div>
                                <div class="form-group">
                                    <label >Description</label>
                                    <textarea type="text" name="description" class="form-control"  placeholder="discount price"></textarea>
                                </div>
                                <div class="form-group">
                                    <label >Image</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="image">
                                            <label class="custom-file-label" >Choose Image</label>
                                        </div>
                                </div>
                                
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Create</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
</div>
</div>

@endsection
