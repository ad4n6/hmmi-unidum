<x-front.layout>
    <x-slot name="pageTitle">
        {{ "Profil - ".ucwords($slug) }}
    </x-slot>
	<x-front.header main_route="{{ $main_route }}"></x-front.header>
	
<section class="single-page-header">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h2>Profil HMSI</h2>
				<ol class="breadcrumb header-bradcrumb justify-content-center">
					<li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Beranda</a></li>
					<li class="breadcrumb-item active" aria-current="page">HMSI</li>
				</ol>
			</div>
		</div>
	</div>
</section>

@if ($slug=='sambutan')
<!--
Start About Section
==================================== -->
<section class="about" id="about">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-xl-6 col-lg-8">
				<!-- section title -->
				<div class="title text-center">
					<h2>Kata-Kata Sambutan</h2>
					<div class="border"></div>
				</div>
				<!-- /section title -->
			</div>
		</div>
		
@foreach ($sambutan as $key=>$value)
		<div class="row ">
			<div class="col-lg-4 mb-5 mb-lg-0">
				<img loading="lazy" src="{{ asset('storage/'.$value->foto) }}" class="img-fluid" alt="{{ $value->pemberi_sambutan }}">
			</div>
			<div class="col-lg-8"><h6>{{ $value->created_at->isoFormat('D MMMM Y') }}</h6>
				{!! $value->isi !!}
				<h4>{{ $value->pemberi_sambutan }}</h4>
				<h5>{{ $value->jabatan }}</h5>
			</div>
		</div> <!-- End row --><br><hr><br>
@endforeach
	</div> <!-- End container -->
</section> <!-- End section -->
    
@elseif ($slug=='pengurus')
<!-- Start Our Team
		=========================================== -->
<section class="team" id="team">
	<div class="container">
		<div class="row justify-content-center">
			<!-- section title -->
			<div class="col-xl-6 col-lg-8">
				<div class="title text-center ">
					<h2>Pengurus HMSI Periode Saat Ini</h2>
					<p>Kepengurusan Aktif Organisasi HMSI UNIDUM 2024-2025</p>
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
		<div class="row">
		

@foreach ($periode->kepengurusans as $key=>$value)
			<!-- team member -->
			<div class="col-lg-4 col-md-6">
				<div class="team-member text-center">
					<div class="member-photo">
						<!-- member photo -->
						<img loading="lazy" class="img-fluid" src="{{ asset('storage/'.$value->mahasiswa->photo) }}" alt="{{ $value->mahasiswa->nama }}">
						<!-- /member photo -->

						<!-- member social profile -->
						<div class="mask">
							<ul class="clearfix">
								<li><a href="{{ $value->mahasiswa->facebook }}" target="_blank"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="{{ $value->mahasiswa->twitter }}" target="_blank"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="{{ $value->mahasiswa->youtube }}" target="_blank"><i class="tf-ion-social-youtube"></i></a></li>
								<li><a href="{{ $value->mahasiswa->instagram }}" target="_blank"><i class="tf-ion-social-instagram"></i></a></li>
							</ul>
						</div>
						<!-- /member social profile -->
					</div>

					<!-- member name & designation -->
					<div class="member-content">
						<h3><a href="{{ route('profil-mahasiswa',['slug'=>$value->mahasiswa->slug]) }}">{{ $value->mahasiswa->nama }}</a></h3>
						<span>{{ $value->jabatan }}</span>
						<p>{{ $value->detail_jabatan }}</p>
					</div>
					<!-- /member name & designation -->

				</div>
			</div>
			<!-- end team member -->

@endforeach

		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- End section -->

<!--Start Contact Us
	=========================================== -->
 <section class="contact-us" id="contact">
 	<div class="container">
 		<div class="row justify-content-center">
			 <!-- section title -->
 			<div class="col-xl-6 col-lg-8">
				<div class="title text-center">
					<h2>Riwayat Kepengurusan HMSI</h2>
					<div class="border"></div>
					
@foreach ($periode_all as $key=>$value)
					<h3><a href="{{ route('profil-kepengurusan',['slug'=>$value->slug]) }}">{{ $value->nama }}</a></h3><hr>
@endforeach
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
 	</div> <!-- end container -->
 </section> <!-- end section -->

  
@elseif ($slug=='kepengurusan')
<!-- Start Our Team
		=========================================== -->
<section class="team" id="team">
	<div class="container">
		<div class="row justify-content-center">
			<!-- section title -->
			<div class="col-xl-6 col-lg-8">
				<div class="title text-center ">
					<h2>Riwayat Kepengurusan HMSI</h2>
					<p>Kepengurusan Organisasi HMSI UNIDUM {{ $periode->nama }}</p>
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
		<div class="row">
		

@foreach ($periode->kepengurusans as $key=>$value)
			<!-- team member -->
			<div class="col-lg-4 col-md-6">
				<div class="team-member text-center">
					<div class="member-photo">
						<!-- member photo -->
						<img loading="lazy" class="img-fluid" src="{{ asset('storage/'.$value->mahasiswa->photo) }}" alt="{{ $value->mahasiswa->nama }}">
						<!-- /member photo -->

						<!-- member social profile -->
						<div class="mask">
							<ul class="clearfix">
								<li><a href="{{ $value->mahasiswa->facebook }}" target="_blank"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="{{ $value->mahasiswa->twitter }}" target="_blank"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="{{ $value->mahasiswa->youtube }}" target="_blank"><i class="tf-ion-social-youtube"></i></a></li>
								<li><a href="{{ $value->mahasiswa->instagram }}" target="_blank"><i class="tf-ion-social-instagram"></i></a></li>
							</ul>
						</div>
						<!-- /member social profile -->
					</div>

					<!-- member name & designation -->
					<div class="member-content">
						<h3><a href="{{ route('profil-mahasiswa',['slug'=>$value->mahasiswa->slug]) }}">{{ $value->mahasiswa->nama }}</a></h3>
						<span>{{ $value->jabatan }}</span>
						<p>{{ $value->detail_jabatan }}</p>
					</div>
					<!-- /member name & designation -->

				</div>
			</div>
			<!-- end team member -->

@endforeach

		</div> <!-- End row -->
	</div> <!-- End container -->
</section> <!-- End section -->

<!--Start Contact Us
	=========================================== -->
 <section class="contact-us" id="contact">
 	<div class="container">
 		<div class="row justify-content-center">
			 <!-- section title -->
 			<div class="col-xl-6 col-lg-8">
				<div class="title text-center">
					<h2>Riwayat Kepengurusan HMSI</h2>
					<div class="border"></div>
					
@foreach ($periode_all as $key=>$value)
					<h3><a href="{{ route('profil-kepengurusan',['slug'=>$value->slug]) }}">{{ $value->nama }}</a></h3><hr>
@endforeach
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
		</div>
 	</div> <!-- end container -->
 </section> <!-- end section -->


@else
	<?php 
	if ($slug=='visi-misi'){
		$content = $profil->visi.''.$profil->misi;
	}elseif ($slug=='sejarah-filosofi'){
		$content = $profil->sejarah.''.$profil->filosofi;
	}elseif ($slug=='arti-logo'){
		$content = $profil->arti_logo;
	}elseif ($slug=='struktur-organisasi'){
		$content = $profil->gambar_struktur;
	}elseif ($slug=='profil-website'){
		$content = $profil->profil_website;
	}else{
		$content = $profil->profil;
	}
	?>
<section class="about-shot-info section-sm">
	<div class="container">
		<div class="row">
			<div class="col-lg-5 mt-4 mt-lg-0"></div>
			<div class="col-lg-2 mt-4 mt-lg-0">
				<img loading="lazy" class="img-fluid text-center" src="{{ asset('storage/'.$profil->logo) }}" alt="Logo HMSI UNIDUM">
			</div>
			<div class="col-lg-5 mt-4 mt-lg-0"></div>
		</div>
		<div class="row">
			<div class="col-lg-12 mt-20">
			{!! $content !!}
			</div>
		</div>
	</div>
</section>
    
@endif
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