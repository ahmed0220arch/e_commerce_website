 @extends('frontend.master')
 @section('main')
     <section class="product_list best_seller" style="margin-top: 100px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="section_tittle text-center">
                        <h2>The Best <span>shop</span></h2>
                    </div>
                </div>
            </div>
            <div class="row align-items-center latest_product_inner">
                        @foreach ($products as $product )
                        <div class="col-lg-3 col-sm-5">
                             <div class="single_product_item">
                                <img height="287.45px" width="270px"  src="/photo_products/{{ $product->image }}" alt="">
                                <div class="single_product_text">
                                    <h4>{{ $product->title }}</h4>
                                    <h3>{{ $product->price }} $</h3>
                                    <a href="{{ route('product_detail',$product->id) }}" class="add_cart">+ Check details<i class="ti-heart"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div class="col-lg-12">
                            <div class="pageination">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Previous">
                                                <i class="ti-angle-double-left"></i>
                                            </a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#">4</a></li>
                                        <li class="page-item"><a class="page-link" href="#">5</a></li>
                                        <li class="page-item"><a class="page-link" href="#">6</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Next">
                                                <i class="ti-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </section>
@endsection