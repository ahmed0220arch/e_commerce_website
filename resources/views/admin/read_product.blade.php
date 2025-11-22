 
@extends('backend.master') 

@section('main')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Products</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <a class="btn btn-primary" href="{{  route('add_product') }}"> Add product </a>
    <section class="content" >
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Products</h3>
              </div>
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Discount price</th>
                    <th>Qty</th>            
                    <th>Created at</th>
                    <th>Updated at</th>
                    <th>Edit</th>
                    <th>Delete</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach ($Products as $product )
                  <tr>
                    <td>{{ $product->id }}</td>
                    <td><img height="100" width="100" src="\photo_products\{{$product->image}}"></td>
                    <td>{{ $product['category_product']['category_name'] }}</td>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->discount_price }}</td>
                    <td>{{ $product->Qty}}</td>
                    <td>{{ $product->created_at ? $product->created_at->format('Y-m-d') : '-' }}</td>            
                    <td>{{ $product->updated_at ? $product->updated_at->format('Y-m-d') : '-' }}</td>
                    <td>
                      <a href="{{ route("edit_product",$product->id) }}" class="btn  btn-warning"><i class="fa fa-edit"></i>Edit</a>
                    </td>
                    <td>
                        <a class="btn  btn-danger" href="{{ route("delete_product",$product->id) }}" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"> Delete</i></button>         
                    </td>
                  </tr>
                  @endforeach
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
  </div>
@endsection

