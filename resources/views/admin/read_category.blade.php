 
@extends('backend.master') 

@section('main')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Categories</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <a class="btn btn-primary" href="{{  route('add_category') }}"> Add Category </a>
    <section class="content" >
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Categories</h3>
              </div>
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>Category</th>
                    <th>Created at</th>
                    <th>Updated at</th>
                    <th>Edit</th>
                    <th>Delete</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach ($categories as $category )
                  <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td>{{ $category->created_at ? $category->created_at->format('Y-m-d') : '-' }}</td>            
                    <td>{{ $category->updated_at ? $category->updated_at->format('Y-m-d') : '-' }}</td>
                    <td>
                      <a href="{{ route("edit_category",$category->id) }}" class="btn btn-warning"><i class="fa fa-edit"></i>Edit</a>
                    </td>
                    <td>
                        <a class="btn  btn-danger" href="{{ route("delete_category",$category->id) }}" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"> Delete</i></button>         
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
