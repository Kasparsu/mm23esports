  <div class="w-full h-fit ">
        <div class="absolute w-full top-auto bg-cover bg-[url('http://localhost:8000/background.gif')] h-full brightness-40"></div>

        <div class="relative z-10 h-full pt-32 mx-32 text-white text-center font-primary">
            <h3 class="text-primary text-2xl">Check out our merch</h3>
            <h1 class="text-6xl">Our most popular</h1>
            <div class="grid grid-cols-4 gap-16">
                @foreach (App\Models\Product::take(4)->get() as $product)
                    <div class="bg-black rounded-xl overflow-hidden">
                        <div class="h-96">
                            <img class="object-cover h-full"  src="{{$product->images[0]}}">
                        </div>
                        <div class="p-4">
                            <h2 class="text-3xl">{{$product->name}}</h2>
                            <h2 class="text-2xl text-primary">${{$product->price}}</h2>
                            <a href="/products/{{$product->id}}" class="text-2xl w-48 border-2 border-white rounded-xl py-2 px-8 hover:bg-white hover:text-primary">Add to cart</a>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </div>
