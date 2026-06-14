<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\BerandaController;
use App\Http\Controllers\Front\ProfilController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\Front\EventController;
use App\Http\Controllers\Front\KaryaIlmiahController;
use App\Http\Controllers\Front\PartnerController;
use App\Http\Controllers\Front\GameController;
use App\Http\Controllers\SocialiteController;
use App\Livewire\ChatComponent;

Route::get('/', [BerandaController::class, 'index']);

Route::get('/profil/{slug}', [ProfilController::class, 'index'])->name('profil');
Route::get('/profil/kepengurusan/{slug}', [ProfilController::class, 'kepengurusan'])->name('profil-kepengurusan');
Route::get('/profil/mahasiswa/{slug}', [ProfilController::class, 'mahasiswa'])->name('profil-mahasiswa');

Route::get('/blog/{slug}', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/kategori/{slug}', [BlogController::class, 'blog_kategori'])->name('blog-kategori');
Route::get('/blog/post/{slug}', [BlogController::class, 'post'])->name('blog-post');

Route::get('/event/{slug}', [EventController::class, 'index'])->name('event');
Route::get('/event/kategori/{slug}', [EventController::class, 'event_kategori'])->name('event-kategori');
Route::get('/event/post/{slug}', [EventController::class, 'post'])->name('event-post');

Route::get('/karya-ilmiah/{slug}', [KaryaIlmiahController::class, 'index'])->name('karya-ilmiah');
Route::get('/karya-ilmiah/kategori/{slug}', [KaryaIlmiahController::class, 'karya_ilmiah_kategori'])->name('karya-ilmiah-kategori');
Route::get('/karya-ilmiah/post/{slug}', [KaryaIlmiahController::class, 'post'])->name('karya-ilmiah-post');

Route::get('/partner', [PartnerController::class, 'index']);

Route::get('/game/{slug}', [GameController::class, 'index'])->name('game');

Route::get('/auth/redirect/{provider}/', [SocialiteController::class, 'redirect'])
    ->name('socialite.redirect');
Route::get('/auth/callback/{provider}/', [SocialiteController::class, 'callback'])
    ->name('socialite.callback');


Route::get('/chat', ChatComponent::class)->name('chat');