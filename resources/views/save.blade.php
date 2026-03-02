<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="{{asset("css/globals.css")}}" />
    <link rel="stylesheet" href="{{asset("css/style5.css")}}" />
  </head>
  <body>
    <div class="cart">
      <div class="div">
        <div class="frame-2">
          <div class="text-wrapper-2">Tempe.co</div>
          <div class="frame-3">
            <div class="frame-4">
              <div class="text-wrapper-3">Shop</div>
              <img class="frame-5" src="img/frame-1.svg" />
            </div>
            <div class="text-wrapper-3">On Sale</div>
            <div class="text-wrapper-3">Kripik Tempe</div>
            <div class="text-wrapper-3">Jenis Produk</div>
          </div>
          <div class="frame-6">
            <img class="img-2" src="img/frame-2.svg" />
            <div class="text-wrapper-4">Search for products...</div>
          </div>
          <img class="frame-7" src="img/frame-5.svg" />
        </div>
        <div class="frame-8">
          <div class="frame-4">
            <div class="text-wrapper-5">Home</div>
            <img class="frame-5" src="img/frame-3.svg" />
          </div>
          <div class="text-wrapper-3">Cart</div>
        </div>
        <img class="line" src="img/line-8.svg" />
        <div class="group">
          <div class="overlap-group">
            <div class="rectangle"></div>
            <div class="frame-9">
              <p class="p">STAY UPTO DATE ABOUT OUR LATEST OFFERS</p>
            </div>
          </div>
        </div>
        <div class="text-wrapper-9">Your cart</div>
        <div class="frame-17">
          <div class="frame-18">
            @php
            use App\Models\Product;
            use App\Models\Order;
            @endphp
            @if (count($cartItems) == 0)
            <div class="w-full h-screen flex items-center justify-content-center">
            <h1 class="text-4xl font-bold text-black text-center mx-auto">Keranjang Anda Kosong</h1>
            </div>
            @else
            @foreach ($cartItems as $item)
                  @php
                    $product = Product::find($item->product_id);
                  @endphp
                  <div class="frame-20">
                    <div class="frame-21">
                      <div class="text-wrapper-10">{{ $product->title }}</div>
                      <div class="frame-22">
                      </div>
                    </div>
            {{-- <div class="image-wrapper"><img class="image" src="img/image-8.png" /></div>
            <div class="frame-19"> --}}
              {{-- <div class="frame-20">
                <div class="frame-21">
                  <div class="text-wrapper-10">Tempe Kriyuk</div>
                  <div class="frame-22">
                  </div>
                </div>
                <div class="text-wrapper-13">Rp. 15.000</div>
              </div>
              <div class="frame-23">
                <img class="img-2" src="img/frame-9.svg" />
                <div class="frame-24">
                  <img class="frame-25" src="img/frame-10.svg" />
                  <div class="text-wrapper-14">1</div>
                  <img class="frame-25" src="img/frame-11.svg" />
                </div>
              </div>
            </div>
          </div>
          <img class="line-3" src="img/line-5.svg" />
          <div class="frame-18">
            <div class="image-wrapper"><img class="image" src="img/image-8-1.png" /></div>
            <div class="frame-19">
              <div class="frame-20">
                <div class="frame-21">
                  <div class="text-wrapper-10">Paket Extra</div>
                  <div class="frame-22">
                    <p class="div-2">
                      <span class="text-wrapper-11">Size: </span> <span class="text-wrapper-12">Medium</span>
                    </p>
                    <p class="div-3">
                      <span class="text-wrapper-11">Rasa: </span> <span class="text-wrapper-12">Pedas</span>
                    </p>
                  </div>
                </div>
                <div class="text-wrapper-13">Rp. 23.000</div>
              </div>
              <div class="frame-23">
                <img class="img-2" src="img/frame-9.svg" />
                <div class="frame-24">
                  <img class="frame-25" src="img/frame-10.svg" />
                  <div class="text-wrapper-14">1</div>
                  <img class="frame-25" src="img/frame-11.svg" />
                </div>
              </div>
            </div>
          </div>
          <img class="line-3" src="img/line-6.svg" />
          <div class="frame-18">
            <div class="image-wrapper"><img class="image" src="img/image-9.png" /></div>
            <div class="frame-19">
              <div class="frame-20">
                <div class="frame-21">
                  <div class="text-wrapper-10">Tempe Krenyes</div>
                  <div class="frame-22">
                    <p class="div-2">
                      <span class="text-wrapper-11">Size: </span> <span class="text-wrapper-12">Large</span>
                    </p>
                    <p class="div-3">
                      <span class="text-wrapper-11">Rasa: </span> <span class="text-wrapper-12">Original</span>
                    </p>
                  </div>
                </div>
                <div class="text-wrapper-13">Rp. 14.000</div>
              </div>
              <div class="frame-23">
                <img class="img-2" src="img/frame-12.svg" />
                <div class="frame-24">
                  <img class="frame-25" src="img/frame-13.svg" />
                  <div class="text-wrapper-14">1</div>
                  <img class="frame-25" src="img/frame-14.svg" />
                </div>
              </div>
            </div>
          </div>
        </div> --}}
        {{-- <div class="frame-26">
          <div class="text-wrapper-15">Order Summary</div>
          <div class="frame-27">
            <div class="frame-28">
              <div class="text-wrapper-16">Subtotal</div>
              <div class="text-wrapper-17">Rp. 52.000</div>
            </div>
            <div class="frame-28">
              <div class="text-wrapper-16">Discount (-20%)</div>
              <div class="text-wrapper-18">Rp. 41.600</div>
            </div>
            <div class="frame-28">
              <div class="text-wrapper-16">Delivery Fee</div>
              <div class="text-wrapper-17">Rp 3.000</div>
            </div>
            <img class="line-3" src="img/line-6-1.svg" />
            <div class="frame-28">
              <div class="text-wrapper-19">Total</div>
              <div class="text-wrapper-20">Rp. 44.600</div>
            </div>
          </div>
          <div class="frame-29">
            <div class="frame-6">
              <img class="img-2" src="img/frame-15.svg" />
              <div class="text-wrapper-4">Add promo code</div>
            </div>
            <div class="frame-30"><div class="text-wrapper-21">Apply</div></div>
          </div>
          <div class="frame-31">
            <div class="text-wrapper-21">Go to Checkout</div>
            <img class="img-2" src="img/arrow-down-bold-1.svg" /> --}}
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
