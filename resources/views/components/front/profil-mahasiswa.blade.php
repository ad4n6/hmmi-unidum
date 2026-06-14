<x-front.layout>
    <x-slot name="pageTitle">
        {{ $mahasiswa->nama }}
    </x-slot>
	@include('components.front.header')
	
  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/page-title-bg.webp);">
      <div class="container position-relative">
        <h1>Profil Mahasiswa</h1>
        <nav class="breadcrumbs">
          <ol>
					<li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
					<li class="breadcrumb-item active" aria-current="page">Profil Mahasiswa</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- About 3 Section -->
    <section id="about-3" class="about-3 section">

      <div class="container">
        <div class="row gy-4 justify-content-between align-items-center">
          <div class="col-lg-6 order-lg-2 position-relative" data-aos="zoom-out">
            <img src="{{ asset('storage/'.$mahasiswa->photo) }}" alt="{{ $mahasiswa->nama }}" class="img-fluid">
            
          </div>
          <div class="col-lg-5 order-lg-1" data-aos="fade-up" data-aos-delay="100">
							
            <h3 class="content-title mb-4">{{ $mahasiswa->nama }}</h3>
						<h4>{{ $jabatan->jabatan }}</h4>
						{!! $mahasiswa->profil_lengkap !!}
            <ul class="list-unstyled list-check">
								<li><a href="{{ $mahasiswa->facebook }}" target="_blank"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="{{ $mahasiswa->twitter }}" target="_blank"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="{{ $mahasiswa->youtube }}" target="_blank"><i class="tf-ion-social-youtube"></i></a></li>
								<li><a href="{{ $mahasiswa->instagram }}" target="_blank"><i class="tf-ion-social-instagram"></i></a></li>
            </ul>

          </div>
        </div>
      </div>
    </section><!-- /About 3 Section -->

  </main>
    
	@include('components.front.footer')
	

</x-front.layout>


<?php 
function cNumToStr($num){
    $hsl = 0;
    if($num < 1000){
        $hsl = $num."x";
    }elseif($num < 1000000){
        $hsl = round($num/1000,1)."K";
    }elseif($num < 1000000000){
        $hsl = round($num/1000000,1)."M";
    }
    return $hsl;
}
?>