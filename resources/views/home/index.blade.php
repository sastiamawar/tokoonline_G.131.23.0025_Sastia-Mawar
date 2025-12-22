@extends('layout')
@section('content')
@php
  $product = App\Models\Product::first();
@endphp
<section class="text-gray-600 body-font">
  <div class="container mx-auto flex px-5 py-24 md:flex-row flex-col items-center">
    <div class="lg:max-w-lg lg:w-full md:w-1/2 w-5/6 mb-10 md:mb-0">
      <img class="object-cover object-center rounded-full" alt="product_image" src="{{ $product->getFirstMediaUrl('products_image') }}">
    </div>
    <div class="lg:flex-grow md:w-1/2 lg:pl-24 md:pl-16 flex flex-col md:items-start md:text-left items-center text-center">
      <h1 class="title-font sm:text-4xl text-3xl mb-4 font-medium text-gray-900">S’Perfume
        <br class="hidden lg:inline-block">Extrait De Perfume
      </h1>
      <h2 class="text-2xl font-medium text-gray-900 title-font mb-2">{{$product->produk_name}}</h2>
      <p class="mb-8 leading-relaxed">{{$product->product_description_short}}</p>
      <div class="flex justify-center">
        <a href = {{ route('product.detail', $product->id) }} class="inline-flex text-white bg-indigo-500 border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded text-lg">Beli Sekarang</a>
        <a href = "{{ route('product.detail', $product->id) }}" class="ml-4 inline-flex text-gray-700 bg-gray-100 border-0 py-2 px-6 focus:outline-none hover:bg-gray-200 rounded text-lg">Lihat Detail</a>
      </div>
    </div>
  </div>
</section>
<section class="text-gray-600 body-font overflow-hidden">
  <h1 class="title-font sm:text-4xl text-3xl mb-4 font-medium text-gray-900 text-center">
    Daftar Produk
  </h1>
  @php
  $products = App\Models\Product::all();
  @endphp
  <div class="container px-5 py-24 mx-auto">
    <div class="-my-8 divide-y-2 divide-gray-100">
      @foreach ( $products as $product )
      <div class="py-8 flex flex-wrap md:flex-nowrap">
        <div class="md:w-64 md:mb-0 mb-6 flex-shrink-0 flex flex-col">
          <img class="h-48 w-48 full" src="{{ $product->getFirstMediaUrl('products_image') }}" alt="gambar produk">
          <h2 class="font-semibold title-font text-gray-700">CATEGORY</h2>
          <span class="mt-1 text-gray-500 text-sm">12 Jun 2019</span>
        </div>
        <div class="md:flex-grow">
          <h2 class="text-2xl font-medium text-gray-900 title-font mb-2">{{$product->produk_name}}</h2>
          <p class="leading-relaxed">{{$product->product_description_short}}</p>
          <a href="{{ route('product.detail', $product->id) }}" class="text-indigo-500 inline-flex items-center mt-4">Lihat Detail
            <a class="w-4 h-4 ml-2" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14"></path>
              <path d="M12 5l7 7-7 7"></path>
            </svg>
          </a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection