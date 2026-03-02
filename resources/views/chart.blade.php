<section class="chart lg:flex lg:flex-col lg:gap-y-9 mx-2 lg:mx-0 lg:px-44 bg-[#F8F4EC]" id="chart">
      <div class="w-full text-center lg:mt-[120px] mb-8">
         <h1 class="text-7xl capitalize font-bold">
            <span class="text-[#8D334E] drop-shadow-xl">Keranjang</span>
            <span class="text-[#ffababc7]">Pesanan</span>
         </h1>
      </div>
      <div class="w-full flex lg:flex-row lg:gap-x-8">
         @php
            use App\Models\Product;
            use App\Models\Order;
         @endphp
         @if (count($cartItems) == 0)
         <div class="w-full h-screen flex items-center justify-content-center">
            <h1 class="text-4xl font-bold text-black text-center mx-auto">Keranjang Anda Kosong</h1>
         </div>
         @else
            {{-- Sisi Kiri: Form Data Diri  --}}
            <div class="lg:basis-1/2 ">
               {{-- eror display --}}
               @if ($errors->any())
                  <div class="alert alert-error mb-4">
                     <ol>
                        @foreach ($errors->all() as $error)
                           <li class="font-semibold text-white">{{ $error }}</li>
                        @endforeach
                     </ol>
                  </div>
               @endif
               <form action="{{ route('checkout.submit') }}" method="POST" class="w-full lg:flex lg:flex-col lg:gap-y-4"
                  enctype="multipart/form-data">
                  @csrf
                  <label class="input  bg-[#8d334e31] flex items-center gap-2">
                     <input type="text" class="grow border-none font-bold text-[#2d2d2db8]" name="name"
                        value="" placeholder="nama"/>
                  </label>
                  <label class="input bg-[#8d334e31] flex items-center gap-2">
                     <input type="text" class="grow border-none font-bold text-[#2d2d2db8]" name="alamat"
                        value="" placeholder="alamat"/>
                  </label>
                  <label class="input bg-[#8d334e31] flex items-center gap-2" for="telp">
                     <input type="text" class="grow border-none" name="telp" placeholder="No.telepon" />
                  </label>

                  <button type="submit"
                     class="btn bg-[#D14D72] text-white lg:w-[160px] lg:mx-auto lg:mt-4">Submit</button>
               </form>
            </div>
            <div class="w-full lg:flex lg:flex-col lg:basis-1/2 lg:gap-y-4">
               @foreach ($cartItems as $item)
                  @php
                     // Retrieve the product details
                     $product = Product::find($item->product_id);
                  @endphp
                  <div class="w-full lg:flex lg:flex-row lg:h-fit px-3 py-4 border-[3px] border-[#8d334e71] relative">
                     <div class="lg:flex lg:flex-col lg:gap-y-5 mx-auto">
                        <h2 class="text-3xl font-bold text-black">{{ $product->title }}</h2>
                        <span class="text-2xl font-light text-black mx-auto">{{ $product->harga }}</span>
                        <div class="flex flex-row">
                           {{-- Tombol Kurangi Jumlah Produk --}}
                           <button class="substract">
                           </button>
                           {{-- Jumlah Produk --}}
                           <div class="quantity mx-auto border-2 border-[#8d334e] px-4" data-price="{{ $product->harga }}">
                              {{ $item->quantity }}</div>
                           {{-- Tombol Tambah Jumlah Produk --}}
                           <button class="add">
                           </button>
                        </div>
                        <div class="absolute lg:top-2 lg:right-3">
                           {{-- Tombol Hapus Produk --}}
                           <button class="remove">
                           </button>
                        </div>
                        </a>
                     </div>
                  </div>
               @endforeach
               <div class="divider"></div>
               <div class="lg:flex lg:flex-col lg:gap-y-1">
                  <div class="flex flex-row">
                     @php
                        $totalPrice = 0;
                     @endphp
                     @foreach ($cartItems as $item)
                        @php
                           // Retrieve the product details
                           $product = Product::find($item->product_id);

                           // Add the price of this item to the total price
                           $totalPrice += $product->price * $item->quantity;
                        @endphp
                        <!-- ... -->
                     @endforeach
                     <h2 class="text-2xl font-semibold text-black lg:basis-1/2">Total</h2>
                     <h2 class="text-2xl font-semibold text-black lg:basis-1/4">Rp</h2>
                     <h2 class="total-price text-2xl font-semibold text-black lg:basis-1/4 ">Rp {{ $totalPrice }}</h2>
                  </div>
               </div>
               <script>
                  // menghapus item dari keranjang
                  document.querySelectorAll('.remove').forEach(function(button, index) {
                     button.addEventListener('click', function() {
                        fetch('/cart-items/{{ $item->id }}', {
                           method: 'DELETE',
                           headers: {
                              'Content-Type': 'application/json',
                              'X-CSRF-TOKEN': '{{ csrf_token() }}'
                           }
                        }).then(function(response) {
                           if (response.ok) {
                              // Remove the cart item from the DOM
                              button.parentElement.remove();
                           }
                        });
                     });
                  });

                  // Mengurangi jumlah item di keranjang
                  document.querySelectorAll('.substract').forEach(function(button, index) {
                     button.addEventListener('click', function() {
                        console.log('substract');
                        updateQuantity(index, -1);
                     });
                  });
                  // Menambah jumlah item di keranjang
                  document.querySelectorAll('.add').forEach(function(button, index) {
                     button.addEventListener('click', function() {
                        updateQuantity(index, 1);
                     });
                  });

                  // Mengupdate jumlah item di keranjang
                  function updateQuantity(index, change) {
                     var quantityElements = document.querySelectorAll('.quantity');
                     var newQuantity = parseInt(quantityElements[index].textContent) + change;

                     if (newQuantity < 0) {
                        newQuantity = 0;
                     }

                     quantityElements[index].textContent = newQuantity;

                     // menyesuaikan total harga
                     // Update the total price
                     var price = parseInt(quantityElements[index].dataset.price);
                     var totalPriceElement = document.querySelector('.total-price');
                     var totalPrice = parseInt(totalPriceElement.textContent.replace('Rp ', '')) + price * change;
                     totalPriceElement.textContent = 'Rp ' + totalPrice;

                     fetch('/cart-items/{{ $item->id }}/quantity', {
                        method: 'POST',
                        headers: {
                           'Content-Type': 'application/json',
                           'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                           quantity: newQuantity
                        })
                     });
                  }
               </script>
         @endif
      </div>
      </div>
   </section>
   <script>
      // menampilkan nama file yang diupload
      document.getElementById('fileInput').addEventListener('change', function(e) {
         document.getElementById('nama-file').textContent = "File: " + e.target.files[0].name;
      });
   </script>

