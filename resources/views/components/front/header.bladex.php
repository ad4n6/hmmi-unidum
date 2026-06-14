@props(['main_route'])
<!--
Fixed Navigation
==================================== -->
<header class="navigation fixed-top">
  <div class="container">
    <!-- main nav -->
    <nav class="navbar navbar-expand-lg navbar-light px-0">
      <!-- logo -->
      <a class="navbar-brand logo" href="{{ url('/') }}" >
        <img loading="lazy" class="logo-default" src="{{ asset('storage/logo/hmsi.png') }}" alt="logo" height="80" />
        <img loading="lazy" class="logo-white" src="{{ asset('storage/logo/hmsi-white.png') }}" alt="logo" height="80" />
      </a>
      <!-- /logo -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
        aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navigation">
        <ul class="navbar-nav ml-auto text-center">
          <li class="nav-item 
@if ($main_route=='beranda')
    active
@endif
">
            <a class="nav-link" href="{{ url('/') }}">Beranda</a>
          </li>
          <li class="nav-item dropdown 
@if ($main_route=='profil')
    active
@endif
">
            <a class="nav-link dropdown-toggle" href="#!" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Profil <i class="tf-ion-chevron-down"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'hmsi']) }}">HMSI</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'visi-misi']) }}">Visi Misi</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'sejarah-filosofi']) }}">Sejarah & Filosofi</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'arti-logo']) }}">Arti Logo</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'struktur-organisasi']) }}">Struktur Organisasi</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'pengurus']) }}">Pengurus HMSI</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'sambutan']) }}">Sambutan</a></li>
              <li><a class="dropdown-item" href="{{ route('profil',['slug'=>'profil-website']) }}">Website HMSI</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown
@if ($main_route=='event')
    active
@endif
">
            <a class="nav-link dropdown-toggle" href="#!" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Aktivitas <i class="tf-ion-chevron-down"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="{{ route('event',['slug'=>'semua']) }}">Semua</a></li>
              <li><a class="dropdown-item" href="{{ route('event-kategori',['slug'=>'sidang-rapat']) }}">Sidang / Rapat</a></li>
              <li><a class="dropdown-item" href="{{ route('event-kategori',['slug'=>'seminar-webinar']) }}">Seminar / Webinar</a></li>
              <li><a class="dropdown-item" href="{{ route('event-kategori',['slug'=>'pelatihan']) }}">Pelatihan</a></li>
              <li><a class="dropdown-item" href="{{ route('event-kategori',['slug'=>'sosial']) }}">Sosial</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown
@if ($main_route=='karya-ilmiah')
    active
@endif
 ">
            <a class="nav-link dropdown-toggle" href="#!" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Karya <i class="tf-ion-chevron-down"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="{{ route('karya-ilmiah',['slug'=>'semua']) }}">Semua</a></li>
              <li><a class="dropdown-item" href="{{ route('karya-ilmiah-kategori',['slug'=>'aplikasi']) }}">Aplikasi</a></li>
              <li><a class="dropdown-item" href="{{ route('karya-ilmiah-kategori',['slug'=>'makalah']) }}">Makalah</a></li>
              <li><a class="dropdown-item" href="{{ route('karya-ilmiah-kategori',['slug'=>'paper']) }}">Paper</a></li>
              <li><a class="dropdown-item" href="{{ route('karya-ilmiah-kategori',['slug'=>'tugas-akhir']) }}">Tugas Akhir</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown 
@if ($main_route=='blog')
    active
@endif
">
            <a class="nav-link dropdown-toggle" href="#!" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Blog <i class="tf-ion-chevron-down"></i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="{{ route('blog',['slug'=>'semua']) }}">Semua</a></li>
              <li><a class="dropdown-item" href="{{ route('blog-kategori',['slug'=>'artikel']) }}">Artikel</a></li>
              <li><a class="dropdown-item" href="{{ route('blog-kategori',['slug'=>'berita']) }}">Berita</a></li>
              <li><a class="dropdown-item" href="{{ route('blog-kategori',['slug'=>'informasi']) }}">Informasi</a></li>
            </ul>
          </li>
          <li class="nav-item 
@if ($main_route=='partner')
    active
@endif
">
<!--
            <a class="nav-link" href="{{ asset('theme/about.html') }}">Partner</a>
          </li>
          <li class="nav-item 
@if ($main_route=='kepengurusan')
    active
@endif
">
            <a class="nav-link" href="{{ asset('theme/service.html') }}">Kepengurusan</a>
          </li>
-->
          <li class="nav-item ">
            <a class="nav-link" target="_blank" href="{{ route('chat') }}">Chat AI Assistent</a>
          </li>
          <li class="nav-item ">
            <a class="nav-link" target="_blank" href="https://universitasdumai.ac.id">Universitas Dumai</a>
          </li>
        </ul>
      </div>
    </nav>
    <!-- /main nav -->
  </div>
</header>
<!--
End Fixed Navigation
==================================== -->
