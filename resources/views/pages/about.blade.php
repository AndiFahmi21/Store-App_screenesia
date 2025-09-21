@extends('layouts.public')

@section ('title', 'About - Store-App')

@section('content')
<!-- heading section -->
<section
     class="text-center text-white d-flex align-items-center justify-content-center"
     style="
        background: url('{{asset('assets/image/Shopping 2.jpg')}}') center/cover no-repeat;
        height: 600px;
      ">
     <div class="container mt-5 teks-bayangan-2 teks-kanan-kiri">
          <h1 class="text-center text-danger">Tentang Store-App</h1>

          <p class="fs-4 fw-bold text-white teks-bayangan teks-kanan-kiri">
               Store-App adalah platform e-commerce terdepan yang berfokus pada
               produk kecantikan alami/elektronik berkualitas/perlengkapan rumah
               tangga. Misi kami adalah memberikan pengalaman belanja online yang
               mudah, aman, dan memuaskan bagi setiap pelanggan.
          </p>

          <p
               class="fs-4 text-center fw-bold text-white teks-bayangan teks-kanan-kiri">
               Kami selalu berupaya untuk menghadirkan koleksi produk terbaik dari
               merek-merek ternama, sekaligus mendukung produsen lokal dengan potensi
               besar. Integritas dan kepuasan pelanggan adalah prioritas utama kami.
          </p>
     </div>
</section>
@endsection