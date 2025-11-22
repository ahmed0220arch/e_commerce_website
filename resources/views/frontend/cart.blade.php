 @extends('frontend.master')
 @section('main')
     <!--================Cart Area =================-->
  <section class="cart_area padding_top">
    <div class="container">
      <div class="cart_inner">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th scope="col">Image</th>
                <th scope="col">Title</th>
                <th scope="col">Price</th>
                <th scope="col">Quantity</th>
                <th scope="col">Total</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($carts as $cart)
              <tr>
                <td>
                  <div class="media">
                    <div class="d-flex">
                      <img height="200px" width="200px"  src="/photo_products/{{ $cart->image }}" alt="">
                    </div>
                    <div class="media-body">
                      <p>{{ $cart->title }}</p>
                    </div>
                  </div>
                </td>
                <td>
                  <h5>${{ number_format($cart->price / $cart->Qty, 2) }}</h5>
                </td>
                <td>
                  <div class="product_count">
                    <span class="input-number-decrement"> <i class="ti-angle-down"></i></span>
                    <input class="input-number" type="text" value="{{ $cart->Qty }}" min="0" max="10">
                    <span class="input-number-increment"> <i class="ti-angle-up"></i></span>
                  </div>
                </td>
                <td>
                  <h5>${{ number_format($cart->price, 2) }}</h5>
                </td>
                <td>
                  <form action="{{ route('remove_cart', $cart->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                  </form>
                </td>
              </tr>
              @endforeach
              @php
                $subtotal = $carts->sum('price');
              @endphp
              <tr>
                <td></td>
                <td></td>
                <td>
                  <h5>Subtotal</h5>
                </td>
                <td>
                  <h5>${{ number_format($subtotal, 2) }}</h5>
                </td>
              </tr>
              <tr class="shipping_area">              
          </table>
          <div class="checkout_btn_inner float-right">
            <a class="btn_1" href="#">Continue Shopping</a>
            <a class="btn_1 checkout_btn_1" href="#">Proceed to checkout</a>
          </div>
        </div>
      </div>
  </section>
  <!--================End Cart Area =================-->
@endsection